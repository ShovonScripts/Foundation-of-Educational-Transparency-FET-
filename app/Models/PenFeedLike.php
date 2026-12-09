<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenFeedLike extends BaseModel
{
    protected $fillable = [
        'user_id',
        'pen_feed_post_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(PenFeedPost::class, 'pen_feed_post_id');
    }
}
