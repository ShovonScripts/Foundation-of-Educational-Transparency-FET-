<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Status;
use App\Models\Traits\HasSortOrder;
use App\Models\Traits\HasStatus;

class Slider extends BaseModel
{
    use HasSortOrder, HasStatus;

    protected string $statusClass = Status::class;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image_desktop',
        'image_mobile',
        'button_text',
        'button_url',
        'overlay_color',
        'overlay_opacity',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'overlay_opacity' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }
}
