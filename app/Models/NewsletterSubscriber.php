<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NewsletterStatus;
use App\Models\Traits\HasStatus;
use Illuminate\Support\Facades\URL;

class NewsletterSubscriber extends BaseModel
{
    use HasStatus;

    protected $table = 'newsletter_subscribers';

    protected string $statusClass = NewsletterStatus::class;

    protected $fillable = [
        'email',
        'name',
        'status',
        'subscribed_at',
        'unsubscribed_at',
        'subscriber_ip',
    ];

    protected function casts(): array
    {
        return [
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    public function scopeSubscribed($query)
    {
        return $query->where('status', NewsletterStatus::Subscribed->value);
    }

    public function subscribe(): void
    {
        $this->status = NewsletterStatus::Subscribed;
        $this->subscribed_at = $this->subscribed_at ?? now();
        $this->save();
    }

    public function unsubscribe(): void
    {
        $this->status = NewsletterStatus::Unsubscribed;
        $this->unsubscribed_at = $this->unsubscribed_at ?? now();
        $this->save();
    }

    public function signedUnsubscribeUrl(): string
    {
        return URL::signedRoute(
            'newsletter.unsubscribe',
            ['email' => $this->email]
        );
    }
}
