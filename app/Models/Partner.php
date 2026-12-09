<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PartnerType;
use App\Enums\Status;
use App\Models\Traits\HasSlug;
use App\Models\Traits\HasSortOrder;
use App\Models\Traits\HasStatus;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Partner extends BaseModel
{
    use HasSlug, HasSortOrder, HasStatus, SoftDeletes;

    protected string $slugSource = 'name';

    protected string $statusClass = Status::class;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'website_url',
        'description',
        'type',
        'status',
        'sort_order',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('homepage_data'));
        static::deleted(fn () => Cache::forget('homepage_data'));
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'type' => PartnerType::class,
        ];
    }
}
