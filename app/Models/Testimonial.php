<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TestimonialStatus;
use App\Models\Traits\HasSortOrder;
use App\Models\Traits\HasStatus;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends BaseModel
{
    use HasSortOrder, HasStatus, SoftDeletes;

    protected string $statusClass = TestimonialStatus::class;

    protected $fillable = [
        'name',
        'designation',
        'organization',
        'quote',
        'photo',
        'status',
        'featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
