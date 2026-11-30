<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public const TOPICS = ['General', 'Trading at the market', 'Car boot sale', 'Advertising', 'Orders', 'Charities'];

    public function show(Request $request): Response
    {
        $topic = $request->query('topic');

        return Inertia::render('Contact', ['topics' => self::TOPICS, 'topic' => in_array($topic, self::TOPICS, true) ? $topic : 'General']);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'topic' => ['required', Rule::in(self::TOPICS)],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['prohibited'], // honeypot for spam bots
        ]);
        unset($data['website']);
        Enquiry::create($data);

        return back()->with('success', 'Message sent. We will get back to you.');
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate(['first_name' => ['nullable', 'string', 'max:80'], 'email' => ['required', 'email', 'max:255'], 'consent' => ['accepted']]);

        // A blank name never wipes one given earlier.
        $name = array_filter(['first_name' => $data['first_name'] ?? null]);
        Subscriber::updateOrCreate(['email' => strtolower($data['email'])], $name + ['consented_at' => now(), 'unsubscribed_at' => null]);

        return back()->with('success', 'You are subscribed.');
    }

    public function showUnsubscribe(Request $request, Subscriber $subscriber): Response
    {
        return Inertia::render('Unsubscribe', ['email' => $subscriber->email, 'action' => $request->fullUrl()]);
    }

    public function unsubscribe(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->update(['unsubscribed_at' => now()]);

        return redirect('/')->with('success', 'You have been unsubscribed.');
    }
}
