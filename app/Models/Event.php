<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EventStatus;
use App\Models\Traits\HasPublishing;
use App\Models\Traits\HasSeo;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasStatus;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 * @property string|null $venue
 * @property string $start_date
 * @property string|null $end_date
 * @property bool $featured
 * @property string $status
 * @property int|null $author_id
 * @property string|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read User|null $author
 * @property-read Collection|GalleryImage[] $galleries
 */
class Event extends BaseModel
{
    use HasPublishing, HasSeo, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected string $slugSource = 'title';

    protected string $statusClass = EventStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'banner_image',
        'venue',
        'address',
        'latitude',
        'longitude',
        'start_date',
        'end_date',
        'status',
        'featured',
        'author_id',
        'published_at',
        'view_count',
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
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(EventGallery::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now());
    }
}
