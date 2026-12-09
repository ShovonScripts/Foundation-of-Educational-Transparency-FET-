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
 * @property string|null $cover_image
 * @property string|null $pdf_file
 * @property string|null $buy_link
 * @property string|null $author_name
 * @property string|null $publisher
 * @property string|null $isbn
 * @property int|null $publication_year
 * @property int|null $page_count
 * @property int|null $book_category_id
 * @property string $status
 * @property bool $featured
 * @property int|null $author_id
 * @property int $view_count
 * @property string|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property-read BookCategory|null $category
 * @property-read User|null $author
 */
class Book extends BaseModel
{
    use HasPublishing, HasSeo, HasSlug, HasStatus, HasUuid, SoftDeletes;

    protected string $slugSource = 'title';

    protected string $statusClass = ContentStatus::class;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'cover_image',
        'pdf_file',
        'buy_link',
        'author_name',
        'publisher',
        'isbn',
        'publication_year',
        'page_count',
        'book_category_id',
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
            'publication_year' => 'integer',
            'page_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }
}
