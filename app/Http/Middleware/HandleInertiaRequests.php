<?php

namespace App\Http\Middleware;

use App\Models\Ad;
use App\Models\Announcement;
use App\Models\Setting;
use App\Support\Present;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        // Sign out accounts that an admin has switched off.
        if ($request->user() && ! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
        }

        return array_merge(parent::share($request), [
            'auth' => fn () => ['user' => $request->user()?->only('id', 'name', 'email', 'phone', 'role')],
            'flash' => fn () => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            // Public details only. Banking details are sent just to the pages that need them.
            'site' => fn () => collect(Setting::values())->except('bank_details')->all(),
            'categories' => config('rsm.categories'),
            'announcements' => fn () => Announcement::current()->orderBy('ends_on')->take(5)->get()
                ->map(fn ($a) => $a->only('id', 'title', 'message', 'type', 'link_url')),
            'ads' => fn () => Ad::current()->get()->groupBy('placement')
                ->map(fn ($group) => $group->map(fn ($ad) => Present::ad($ad))->values()),
        ]);
    }
}
