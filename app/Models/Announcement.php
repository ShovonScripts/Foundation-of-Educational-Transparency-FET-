<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends BaseModel
{
    use HasSortOrder, SoftDeletes;

    protected $fillable = [
        'content',
        'link',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
