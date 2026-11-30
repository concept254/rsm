<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TraderApplication;
use App\Support\Images;
use App\Support\Present;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/** What every signed-in person can do: profile, orders and trader application. */
class AccountController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Account', [
            'orders' => Order::where('user_id', $user->id)->with('items.store', 'marketDay')->latest()->take(20)->get()->map(fn ($o) => Present::order($o)),
            'applications' => $user->applications()->latest()->get()->map(fn ($a) => [
                'id' => $a->id, 'business_name' => $a->business_name, 'status' => $a->status, 'note' => $a->review_note, 'date' => $a->created_at->toDateString(),
            ]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'current_password' => [Rule::requiredIf(fn () => $request->filled('password') || $request->input('email') !== $user->email), 'nullable', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);
        unset($data['current_password']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        if (isset($data['password'])) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        return back()->with('success', 'Profile saved.');
    }

    public function apply(Request $request): Response
    {
        return Inertia::render('Apply', [
            'open' => $request->user()->applications()->whereIn('status', ['pending', 'waitlisted'])->exists(),
        ]);
    }

    public function submitApplication(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->applications()->whereIn('status', ['pending', 'waitlisted'])->exists()) {
            return redirect('/account')->with('error', 'You already have an application waiting for review.');
        }

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'category' => ['required', Rule::in(config('rsm.categories'))],
            'product_type' => ['required', Rule::in(['new', 'second_hand'])],
            'description' => ['required', 'string', 'max:3000'],
            'motivation' => ['nullable', 'string', 'max:2000'],
            'online_links' => ['nullable', 'string', 'max:500'],
            'alternate_name' => ['nullable', 'string', 'max:120'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => Images::RULES,
            'acknowledge' => ['accepted'],
        ]);

        $user->update(['phone' => $data['phone']]);
        $photos = array_map(fn ($file) => Images::store($file, 'applications'), $request->file('photos', []));
        unset($data['phone'], $data['acknowledge']);

        TraderApplication::create(array_merge($data, ['user_id' => $user->id, 'photos' => $photos, 'status' => 'pending']));

        return redirect('/account')->with('success', 'Application sent. The market team will review it.');
    }
}
