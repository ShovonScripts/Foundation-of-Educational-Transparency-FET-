<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContentPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public NewsletterSubscriber $subscriber,
        public array $content,
    ) {}

    public function build(): static
    {
        return $this
            ->subject("New {$this->content['type']}: {$this->content['title']}")
            ->view('emails.content-published')
            ->with([
                'siteName' => config('fet.name', config('app.name')),
                'unsubscribeUrl' => $this->subscriber->signedUnsubscribeUrl(),
            ]);
    }
}
