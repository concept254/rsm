<?php

namespace App\Http\Controllers;

use App\Models\MarketDay;
use App\Models\Order;
use App\Models\Product;
use App\Support\Present;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function basket(): Response
    {
        return Inertia::render('Basket', [
            'days' => MarketDay::upcoming()->take(6)->get()->map(fn ($d) => ['id' => $d->id, 'date' => $d->date->toDateString()]),
        ]);
    }

    /** Fresh prices and stock for the items saved in the visitor's browser. */
    public function lookup(Request $request): JsonResponse
    {
        $ids = collect(explode(',', (string) $request->query('ids')))->map(fn ($id) => (int) $id)->filter()->take(50);

        return response()->json(Product::live()->with('store', 'activeSpecial')->whereIn('id', $ids)->get()->map(fn ($p) => Present::product($p)));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
            'market_day_id' => ['required', 'integer'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $day = MarketDay::upcoming()->whereKey($data['market_day_id'])->first();
            if (! $day) {
                throw ValidationException::withMessages(['market_day_id' => 'Choose an upcoming collection Sunday.']);
            }

            // Prices and stock always come from the database, never from the browser.
            $products = Product::live()->with('activeSpecial')->whereIn('id', array_column($data['items'], 'id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $lines = [];
            foreach ($data['items'] as $item) {
                $product = $products->get($item['id']);
                if (! $product) {
                    throw ValidationException::withMessages(['items' => 'An item in your basket is no longer available. Remove it and try again.']);
                }
                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages(['items' => "Only {$product->stock} of \"{$product->name}\" left."]);
                }
                $lines[] = [
                    'store_id' => $product->store_id, 'product_id' => $product->id, 'name' => $product->name,
                    'price_cents' => $product->currentPriceCents(), 'quantity' => $item['quantity'], 'status' => 'new',
                ];
                $product->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'reference' => 'RSM-'.Str::upper(Str::random(8)),
                'user_id' => $request->user()?->id,
                'market_day_id' => $day->id,
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'notes' => $data['notes'] ?? null,
                'total_cents' => array_sum(array_map(fn ($l) => $l['price_cents'] * $l['quantity'], $lines)),
            ]);
            $order->items()->createMany($lines);

            return $order;
        });

        return redirect(URL::signedRoute('orders.show', ['order' => $order->reference]))->with('success', 'Order placed.');
    }

    public function order(Order $order): Response
    {
        return Inertia::render('OrderPlaced', ['order' => Present::order($order->load('items.store', 'marketDay'))]);
    }
}
