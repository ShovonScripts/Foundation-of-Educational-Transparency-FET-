<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Status;
use App\Models\Traits\HasSortOrder;
use App\Models\Traits\HasStatus;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends BaseModel
{
    use HasSortOrder, HasStatus, SoftDeletes;

    protected string $statusClass = Status::class;

    protected $fillable = [
        'question',
        'answer',
        'category',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
