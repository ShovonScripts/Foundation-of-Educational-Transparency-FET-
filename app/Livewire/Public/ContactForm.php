<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Jobs\SendContactNotificationJob;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:255')]
    public string $subject = '';

    #[Validate('required|string|min:5')]
    public string $message = '';

    public ?string $successMessage = null;

    public ?string $errorMessage = null;

    public function submit(): void
    {
        $this->successMessage = null;
        $this->errorMessage = null;

        $validated = $this->validate();

        try {
            $contactMessage = ContactMessage::create($validated);
            dispatch(new SendContactNotificationJob($contactMessage));

            $this->reset(['name', 'email', 'subject', 'message']);
            $this->successMessage = 'Thank you for your message. We will get back to you soon.';
        } catch (\Throwable $e) {
            Log::error('[Livewire\ContactForm] Failed to submit contact form', [
                'error' => $e->getMessage(),
            ]);
            $this->errorMessage = 'Failed to send your message. Please try again.';
        }
    }

    public function render()
    {
        return view('livewire.public.contact-form');
    }
}
