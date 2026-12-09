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
 * @property string|null $file_path
 * @property string|null $file_type
 * @property int|null $file_size
 * @property string|null $thumbnail
 * @property string|null $external_url
 * @property int|null $resource_category_id
 * @property string $status
 * @property int|null $author_id
 * @property int $download_count
 * @property string|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read ResourceCategory|null $category
 * @property-read User|null $author
 */
class Resource extends BaseModel
{
    use HasPublishing, HasSeo, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected string $slugSource = 'title';

    protected string $statusClass = ContentStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'thumbnail',
        'external_url',
        'resource_category_id',
        'status',
        'featured',
        'author_id',
        'published_at',
        'download_count',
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
            'file_size' => 'integer',
            'download_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'resource_category_id');
    }
}
