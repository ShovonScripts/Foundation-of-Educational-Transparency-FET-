<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    protected array $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    protected array $documentExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'];

    protected array $videoExtensions = ['mp4', 'webm'];

    public function store(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $type = $this->typeFromExtension($ext);
        $path = $file->store("media/{$type}s", 'public');

        if ($type === 'image') {
            $this->registerAndProcess($file, $path, $ext);
        }

        return $path;
    }

    protected function registerAndProcess(UploadedFile $file, string $path, string $ext): void
    {
        [$width, $height] = $this->dimensions($path);

        $media = Media::create([
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'type' => 'image',
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'extension' => $ext,
            'size' => $file->getSize(),
            'width' => $width,
            'height' => $height,
        ]);

        app(ImageProcessor::class)->process($media);
    }

    protected function dimensions(string $path): array
    {
        $absolute = Storage::disk('public')->path($path);
        $size = @getimagesize($absolute);

        return $size ? [$size[0], $size[1]] : [null, null];
    }

    public function typeFromExtension(string $ext): string
    {
        $ext = strtolower($ext);

        if (in_array($ext, $this->imageExtensions, true)) {
            return 'image';
        }

        if (in_array($ext, $this->documentExtensions, true)) {
            return 'document';
        }

        if (in_array($ext, $this->videoExtensions, true)) {
            return 'video';
        }

        return 'other';
    }

    public function humanFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }

    public function imageExtensions(): array
    {
        return $this->imageExtensions;
    }

    public function documentExtensions(): array
    {
        return $this->documentExtensions;
    }

    public function videoExtensions(): array
    {
        return $this->videoExtensions;
    }

    public function allExtensions(): array
    {
        return array_merge($this->imageExtensions, $this->documentExtensions, $this->videoExtensions);
    }
}
