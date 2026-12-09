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
 * @property string|null $excerpt
 * @property string|null $content
 * @property string|null $featured_image
 * @property int|null $pen_category_id
 * @property string $status
 * @property bool $featured
 * @property int|null $author_id
 * @property int $view_count
 * @property string|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read PenCategory|null $category
 * @property-read User|null $author
 */
class PenArticle extends BaseModel
{
    use HasPublishing, HasSeo, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected string $slugSource = 'title';

    protected string $statusClass = ContentStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'pen_category_id',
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
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PenCategory::class, 'pen_category_id');
    }
}
