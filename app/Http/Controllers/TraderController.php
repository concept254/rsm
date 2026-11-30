<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Present;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TraderController extends Controller
{
    public function dashboard(Request $request): Response
    {
        $store = $request->user()->store;
        $items = OrderItem::where('store_id', $store?->id ?? 0);

        return Inertia::render('TraderDashboard', [
            'store' => $store ? $store->only('id', 'name', 'slug', 'status', 'review_note') : null,
            'stats' => [
                'products' => $store?->products()->count() ?? 0,
                'waiting' => $store ? $store->products()->where('status', 'pending')->count() + $store->specials()->where('status', 'pending')->count() + $store->gallery()->where('status', 'pending')->count() : 0,
                'open_items' => (clone $items)->whereIn('status', ['new', 'ready'])->count(),
                'sales_cents' => (int) (clone $items)->where('status', 'collected')->sum(DB::raw('price_cents * quantity')),
            ],
            'low' => $store ? $store->products()->where('stock', '<=', 2)->orderBy('stock')->take(6)->get(['id', 'name', 'stock']) : [],
            'bookings' => Booking::where('user_id', $request->user()->id)->with('marketDay')->latest()->take(4)->get()->map(fn ($b) => Present::booking($b)),
        ]);
    }

    public function orders(Request $request): Response
    {
        $store = $request->user()->store;
        $orders = Order::whereHas('items', fn ($q) => $q->where('store_id', $store?->id ?? 0))
            ->with('items.store', 'marketDay')->latest()->paginate(15)
            ->through(fn ($o) => Present::order($o, $store->id));

        return Inertia::render('Orders', ['area' => 'trader', 'orders' => $orders]);
    }

    public function updateItem(Request $request, OrderItem $item): RedirectResponse
    {
        abort_unless($request->user()->store && $item->store_id === $request->user()->store->id, 403);
        self::setItemStatus($request, $item);

        return back()->with('success', 'Order updated.');
    }

    /** Shared with the admin order screen. Cancelling puts the stock back, once. */
    public static function setItemStatus(Request $request, OrderItem $item): void
    {
        $status = $request->validate(['status' => ['required', Rule::in(['new', 'ready', 'collected', 'cancelled'])]])['status'];

        DB::transaction(function () use ($item, $status) {
            $fresh = OrderItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            abort_if($fresh->status === 'cancelled', 422, 'A cancelled item cannot be reopened.');
            $fresh->update(['status' => $status]);
            if ($status === 'cancelled' && $fresh->product_id) {
                DB::table('products')->where('id', $fresh->product_id)->increment('stock', $fresh->quantity);
            }
        });
    }
}
