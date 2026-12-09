<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Status;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasStatus;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogTag extends BaseModel
{
    use HasSlug, HasStatus, SoftDeletes;

    protected string $slugSource = 'name';

    protected string $statusClass = Status::class;

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    public function blogs(): BelongsToMany
    {
        return $this->belongsToMany(Blog::class, 'blog_tag_relations', 'blog_tag_id', 'blog_id');
    }
}
