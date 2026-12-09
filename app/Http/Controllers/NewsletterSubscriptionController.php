<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

class NewsletterSubscriptionController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email' => ['required', 'string', 'email', 'max:255'],
                'name' => ['nullable', 'string', 'max:255'],
            ]);

            $subscriber = NewsletterSubscriber::where('email', $validated['email'])->first();

            if ($subscriber) {
                if ($subscriber->status->value === 'unsubscribed') {
                    $subscriber->subscribe();
                }
            } else {
                NewsletterSubscriber::create([
                    'email' => $validated['email'],
                    'name' => $validated['name'] ?? null,
                    'status' => 'subscribed',
                    'subscribed_at' => now(),
                    'subscriber_ip' => $request->ip(),
                ]);
            }

            return back()->with('success', 'Successfully subscribed to the newsletter!');
        } catch (\Throwable $e) {
            Log::error('[NewsletterSubscriptionController] Failed to subscribe', [
                'error' => $e->getMessage(),
                'email' => $request->input('email'),
            ]);

            return back()->with('error', 'Failed to subscribe. Please try again.');
        }
    }

    public function unsubscribe(Request $request): RedirectResponse
    {
        try {
            $email = $request->query('email');

            $subscriber = NewsletterSubscriber::where('email', $email)->first();

            if ($subscriber && $subscriber->status->value === 'subscribed') {
                $subscriber->unsubscribe();
            }

            return redirect()->route('home')->with('success', 'You have been unsubscribed from the newsletter.');
        } catch (\Throwable $e) {
            Log::error('[NewsletterSubscriptionController] Failed to unsubscribe', [
                'error' => $e->getMessage(),
                'email' => $request->query('email'),
            ]);

            return redirect()->route('home')->with('error', 'Failed to unsubscribe. Please try again.');
        }
    }

    public static function signedUnsubscribeUrl(string $email): string
    {
        return URL::signedRoute('newsletter.unsubscribe', ['email' => $email]);
    }
}
