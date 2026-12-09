<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $media_id
 * @property string $size_key
 * @property string $path
 * @property int|null $width
 * @property int|null $height
 * @property int|null $file_size
 * @property string|null $mime_type
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $url
 * @property-read Media $media
 */
class MediaVariant extends BaseModel
{
    protected $fillable = [
        'media_id',
        'size_key',
        'path',
        'width',
        'height',
        'file_size',
        'mime_type',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'file_size' => 'integer',
        ];
    }

    public function url(): Attribute
    {
        return Attribute::get(fn (): string => Storage::url($this->path));
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}
