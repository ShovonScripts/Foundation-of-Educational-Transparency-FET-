<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Status;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResourceCategory extends BaseModel
{
    use HasSlug, HasStatus, SoftDeletes;

    protected string $slugSource = 'name';

    protected string $statusClass = Status::class;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'status',
    ];

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class, 'resource_category_id');
    }
}
