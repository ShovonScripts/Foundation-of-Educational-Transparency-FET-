<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContactStatus;
use App\Models\Traits\HasStatus;

class ContactMessage extends BaseModel
{
    use HasStatus;

    protected string $statusClass = ContactStatus::class;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'read_at',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'replied_at' => 'datetime',
        ];
    }

    public function scopeUnread($query)
    {
        return $query->where('status', ContactStatus::Unread->value);
    }

    public function markAsRead(): void
    {
        $this->status = ContactStatus::Read;
        $this->read_at = $this->read_at ?? now();
        $this->save();
    }

    public function markAsReplied(): void
    {
        $this->status = ContactStatus::Replied;
        $this->replied_at = $this->replied_at ?? now();
        $this->save();
    }
}
