<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Enquiry;
use App\Models\MarketDay;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Store;
use App\Models\Subscriber;
use App\Support\Present;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function dashboard(Request $request): Response
    {
        // Staff see the overview without money figures.
        $money = $request->user()->hasRole('super_admin', 'manager');
        $next = MarketDay::upcoming()->first();

        $weeks = collect();
        if ($money) {
            $start = today()->startOfWeek()->subWeeks(7);
            $items = OrderItem::where('status', '!=', 'cancelled')->where('created_at', '>=', $start)->get(['price_cents', 'quantity', 'created_at']);
            $weeks = collect(range(0, 7))->map(function ($i) use ($start, $items) {
                $from = $start->copy()->addWeeks($i);
                $to = $from->copy()->addWeek();

                return [
                    'label' => $from->format('j M'),
                    'value' => $items->filter(fn ($x) => $x->created_at >= $from && $x->created_at < $to)->sum(fn ($x) => $x->price_cents * $x->quantity),
                ];
            });
        }

        return Inertia::render('AdminDashboard', [
            'stats' => [
                'approvals' => ApprovalController::pendingCount(),
                'traders' => Store::live()->count(),
                'next_bookings' => $next ? Booking::where('market_day_id', $next->id)->whereIn('status', ['pending', 'approved'])->count() : 0,
                'enquiries' => Enquiry::where('is_handled', false)->count(),
                'subscribers' => Subscriber::whereNull('unsubscribed_at')->count(),
                'orders' => Order::where('created_at', '>=', today()->subDays(30))->count(),
                'booking_income_cents' => $money ? (int) Booking::where('payment_status', 'paid')->where('updated_at', '>=', today()->subDays(30))->sum('amount_cents') : null,
            ],
            'nextMarket' => $next?->date->toDateString(),
            'weeks' => $weeks,
            'activity' => $money ? ActivityLog::with('user')->latest('id')->take(10)->get()->map(fn ($a) => [
                'id' => $a->id, 'action' => $a->action, 'who' => $a->user?->name, 'when' => $a->created_at->diffForHumans(),
            ]) : [],
        ]);
    }

    public function bookings(Request $request): Response
    {
        $status = (string) $request->query('status');
        $query = Booking::with('marketDay', 'user.store')->latest();
        if (in_array($status, ['pending', 'approved', 'declined', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        return Inertia::render('AdminBookings', [
            'status' => $status,
            'bookings' => $query->paginate(20)->withQueryString()->through(fn ($b) => Present::booking($b)),
        ]);
    }

    public function updateBooking(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['approved', 'declined', 'cancelled'])],
            'payment_status' => ['sometimes', Rule::in(['unpaid', 'paid'])],
        ]);
        abort_if(! $data, 422);
        abort_if($booking->status === 'cancelled', 422, 'This booking was cancelled.');
        $booking->update($data);
        ActivityLog::record("Booking #{$booking->id}: ".implode(', ', $data));

        return back()->with('success', 'Booking updated.');
    }

    public function orders(): Response
    {
        return Inertia::render('Orders', [
            'area' => 'admin',
            'orders' => Order::with('items.store', 'marketDay')->latest()->paginate(15)->through(fn ($o) => Present::order($o)),
        ]);
    }

    public function updateItem(Request $request, OrderItem $item): RedirectResponse
    {
        TraderController::setItemStatus($request, $item);
        ActivityLog::record("Order item #{$item->id} updated");

        return back()->with('success', 'Order updated.');
    }

    public function enquiries(): Response
    {
        return Inertia::render('AdminEnquiries', [
            'enquiries' => Enquiry::orderBy('is_handled')->latest()->paginate(20)->through(fn ($e) => [
                'id' => $e->id, 'name' => $e->name, 'email' => $e->email, 'phone' => $e->phone, 'topic' => $e->topic,
                'message' => $e->message, 'is_handled' => $e->is_handled, 'date' => $e->created_at->toDateString(),
            ]),
        ]);
    }

    public function toggleEnquiry(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->update(['is_handled' => ! $enquiry->is_handled]);

        return back();
    }

    public function subscribers(): Response
    {
        return Inertia::render('AdminSubscribers', [
            'subscribers' => Subscriber::latest()->paginate(30)->through(fn ($s) => [
                'id' => $s->id, 'first_name' => $s->first_name, 'email' => $s->email, 'date' => $s->consented_at->toDateString(), 'active' => ! $s->unsubscribed_at,
            ]),
        ]);
    }

    public function exportSubscribers()
    {
        ActivityLog::record('Exported the subscriber list');

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'first_name', 'consented_at', 'unsubscribe_link'], escape: '');
            Subscriber::whereNull('unsubscribed_at')->orderBy('id')->each(function ($s) use ($out) {
                // A leading =, +, - or @ would be run as a formula by spreadsheets.
                $safe = fn (?string $value) => preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'".$value : (string) $value;
                fputcsv($out, [$safe($s->email), $safe($s->first_name), $s->consented_at->toDateTimeString(), URL::signedRoute('unsubscribe', $s)], escape: '');
            });
            fclose($out);
        }, 'subscribers.csv', ['Content-Type' => 'text/csv']);
    }

    public function settings(): Response
    {
        return Inertia::render('AdminSettings', ['values' => Setting::values()]);
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(config('rsm.settings')) as $key) {
            $rules[$key] = match (true) {
                str_starts_with($key, 'fee_') => ['required', 'numeric', 'min:0', 'max:100000'],
                in_array($key, ['facebook', 'instagram', 'tiktok', 'x', 'youtube', 'hero_fallback_url'], true) => ['nullable', 'url:http,https', 'max:500'],
                $key === 'email' => ['required', 'email'],
                default => ['nullable', 'string', 'max:1000'],
            };
        }
        foreach ($request->validate($rules) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
        ActivityLog::record('Updated site settings');

        return back()->with('success', 'Settings saved.');
    }
}
