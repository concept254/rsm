<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MarketDay;
use App\Models\Setting;
use App\Support\Present;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $settings = Setting::values();

        return Inertia::render('Bookings', [
            'types' => collect($this->typesFor($user->role))->map(fn ($key) => [
                'value' => $key,
                'label' => config("rsm.booking_types.$key.label"),
                'fee_cents' => $this->cents($settings[config("rsm.booking_types.$key.setting")]),
            ])->values(),
            'extraTableCents' => $this->cents($settings['fee_extra_table']),
            'days' => MarketDay::upcoming()->take(12)->get()->map(fn ($d) => ['id' => $d->id, 'date' => $d->date->toDateString(), 'has_boot_sale' => $d->has_boot_sale]),
            'bankDetails' => $settings['bank_details'],
            'bookings' => Booking::where('user_id', $user->id)->with('marketDay')->latest()->take(30)->get()->map(fn ($b) => Present::booking($b)),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'market_day_id' => ['required', 'integer'],
            'type' => ['required', Rule::in($this->typesFor($user->role))],
            'extra_tables' => ['nullable', 'integer', 'min:0', 'max:4'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $user) {
            // Locking the day stops two quick clicks creating two bookings.
            $day = MarketDay::upcoming()->whereKey($data['market_day_id'])->lockForUpdate()->first();
            if (! $day) {
                throw ValidationException::withMessages(['market_day_id' => 'Choose an upcoming market Sunday.']);
            }
            if ($data['type'] === 'boot_sale' && ! $day->has_boot_sale) {
                throw ValidationException::withMessages(['market_day_id' => 'There is no car boot sale on that Sunday.']);
            }
            $duplicate = Booking::where(['market_day_id' => $day->id, 'user_id' => $user->id, 'type' => $data['type']])
                ->whereIn('status', ['pending', 'approved'])->exists();
            if ($duplicate) {
                throw ValidationException::withMessages(['market_day_id' => 'You already have this booking for that Sunday.']);
            }

            $settings = Setting::values();
            $extra = $data['type'] === 'stall' ? (int) ($data['extra_tables'] ?? 0) : 0;
            $amount = $this->cents($settings[config("rsm.booking_types.{$data['type']}.setting")]) + $extra * $this->cents($settings['fee_extra_table']);

            Booking::create([
                'market_day_id' => $day->id, 'user_id' => $user->id, 'type' => $data['type'], 'extra_tables' => $extra,
                'amount_cents' => $amount, 'status' => 'pending', 'payment_status' => 'unpaid', 'note' => $data['note'] ?? null,
            ]);
        });

        return back()->with('success', 'Booking requested. Pay and upload your proof of payment to secure it.');
    }

    public function proof(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless(in_array($booking->status, ['pending', 'approved'], true) && $booking->payment_status !== 'paid', 403);
        $request->validate(['proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120']]);

        if ($booking->proof_path) {
            Storage::disk('local')->delete($booking->proof_path);
        }
        // Kept on the private disk: only the owner and the office can open it.
        $booking->update(['proof_path' => $request->file('proof')->store('proofs', 'local'), 'payment_status' => 'proof_uploaded']);

        return back()->with('success', 'Proof of payment uploaded.');
    }

    public function download(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($booking->user_id === $user->id || $user->hasRole('super_admin', 'manager'), 403);
        abort_unless($booking->proof_path && Storage::disk('local')->exists($booking->proof_path), 404);

        return Storage::disk('local')->download($booking->proof_path);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->payment_status === 'unpaid' && in_array($booking->status, ['pending', 'approved'], true), 403);
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    private function typesFor(string $role): array
    {
        // Anyone with an account can book a boot sale bay. Stalls are for approved traders.
        return $role === 'trader' ? ['stall', 'table', 'boot_sale'] : ['boot_sale'];
    }

    private function cents(string $rand): int
    {
        return (int) round((float) $rand * 100);
    }
}
