<?php

declare(strict_types=1);

namespace App\Models;

class Setting extends BaseModel
{
    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [];
    }
}
