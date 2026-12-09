<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class NewsletterSubscribe extends Component
{
    #[Validate('required|string|email|max:255')]
    public string $email = '';

    public string $buttonText = 'Subscribe';

    public ?string $successMessage = null;

    public ?string $errorMessage = null;

    public function subscribe(): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        $validated = $this->validate();

        try {
            $subscriber = NewsletterSubscriber::where('email', $validated['email'])->first();

            if ($subscriber) {
                if ($subscriber->status->value === 'unsubscribed') {
                    $subscriber->subscribe();
                }
            } else {
                NewsletterSubscriber::create([
                    'email' => $validated['email'],
                    'status' => 'subscribed',
                    'subscribed_at' => now(),
                    'subscriber_ip' => request()->ip(),
                ]);
            }

            $this->reset('email');
            $this->successMessage = 'Successfully subscribed to the newsletter!';
        } catch (\Throwable $e) {
            Log::error('[Livewire\NewsletterSubscribe] Failed to subscribe', [
                'error' => $e->getMessage(),
                'email' => $this->email,
            ]);
            $this->errorMessage = 'Failed to subscribe. Please try again.';
        }
    }

    public function render()
    {
        return view('livewire.public.newsletter-subscribe');
    }
}
