<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Traits\HasPublishing;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FetVideoNews extends BaseModel
{
    use HasPublishing, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected $table = 'fet_video_news';

    protected string $slugSource = 'title';

    protected string $statusClass = ContentStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'youtube_url',
        'youtube_id',
        'thumbnail_url',
        'channel_name',
        'status',
        'featured',
        'author_id',
        'published_at',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'published_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
