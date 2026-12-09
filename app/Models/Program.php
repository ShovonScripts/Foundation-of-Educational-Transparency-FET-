<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Traits\HasPublishing;
use App\Models\Traits\HasSeo;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property string $title
 * @property string $slug
 * @property string|null $short_description
 * @property string|null $description
 * @property string|null $thumbnail
 * @property string|null $banner_image
 * @property string|null $icon
 * @property string $status
 * @property int|null $author_id
 * @property string|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read User|null $author
 */
class Program extends BaseModel
{
    use HasPublishing, HasSeo, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected string $slugSource = 'title';

    protected string $statusClass = ContentStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'banner_image',
        'icon',
        'status',
        'featured',
        'author_id',
        'published_at',
        'view_count',
        'start_date',
        'end_date',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'canonical_url',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'published_at' => 'datetime',
            'view_count' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
