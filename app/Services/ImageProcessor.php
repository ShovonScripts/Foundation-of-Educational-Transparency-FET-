<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use App\Models\MediaVariant;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageProcessor
{
    protected array $supportedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    protected bool $gdAvailable = false;

    public function __construct()
    {
        $this->gdAvailable = extension_loaded('gd') && function_exists('imagecreatetruecolor');
    }

    public function process(Media $media): void
    {
        if ($media->type !== 'image') {
            return;
        }

        $ext = strtolower($media->extension);
        if (! in_array($ext, $this->supportedExtensions, true)) {
            return;
        }

        if (! $this->gdAvailable) {
            $this->storeOriginalAsVariant($media);

            return;
        }

        try {
            $this->storeOriginalAsVariant($media);
            $this->generateVariants($media);
        } catch (\Throwable $e) {
            Log::warning("Image processing failed for media #{$media->id}: {$e->getMessage()}");
        }
    }

    public function supportsProcessing(): bool
    {
        return $this->gdAvailable;
    }

    protected function storeOriginalAsVariant(Media $media): void
    {
        MediaVariant::updateOrCreate(
            ['media_id' => $media->id, 'size_key' => 'original'],
            [
                'path' => $media->path,
                'width' => $media->width,
                'height' => $media->height,
                'file_size' => $media->size,
                'mime_type' => $media->mime_type,
            ]
        );
    }

    protected function generateVariants(Media $media): void
    {
        $sizes = config('image-sizes.sizes', []);
        $webpEnabled = config('image-sizes.webp.enabled', true);
        $webpQuality = config('image-sizes.webp.quality', 80);

        $sourcePath = Storage::disk('public')->path($media->path);

        foreach ($sizes as $sizeKey => $config) {
            $this->generateSize($media, $sourcePath, $sizeKey, $config);

            if ($webpEnabled) {
                $this->generateWebp($media, $sourcePath, $sizeKey, $config, $webpQuality);
            }
        }
    }

    protected function generateSize(Media $media, string $sourcePath, string $sizeKey, array $config): void
    {
        $variantDir = dirname($media->path)."/{$sizeKey}";
        $ext = strtolower($media->extension);
        $filename = pathinfo($media->path, PATHINFO_FILENAME).'.'.$ext;
        $destDir = Storage::disk('public')->path($variantDir);

        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destPath = "{$destDir}/{$filename}";
        $relativePath = "{$variantDir}/{$filename}";

        $existing = MediaVariant::where('media_id', $media->id)
            ->where('size_key', $sizeKey)
            ->first();

        if ($existing && Storage::disk('public')->exists($existing->path)) {
            return;
        }

        [$srcW, $srcH] = $media->width && $media->height ? [$media->width, $media->height] : $this->getDimensions($sourcePath);
        if (! $srcW || ! $srcH) {
            return;
        }

        $targetW = $config['width'];
        $targetH = $config['height'];
        $crop = $config['crop'] ?? false;
        $quality = $config['quality'] ?? 85;

        $image = $this->createImage($sourcePath, $ext);
        if (! $image) {
            return;
        }

        [$thumbW, $thumbH] = $crop
            ? [$targetW, $targetH]
            : $this->fitDimensions($srcW, $srcH, $targetW, $targetH);

        $thumb = imagecreatetruecolor($thumbW, $thumbH);

        if ($ext === 'png') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }

        imagecopyresampled($thumb, $image, 0, 0, 0, 0, $thumbW, $thumbH, $srcW, $srcH);

        if ($crop && ($thumbW > $targetW || $thumbH > $targetH)) {
            $cropped = imagecreatetruecolor($targetW, $targetH);
            if ($ext === 'png') {
                imagealphablending($cropped, false);
                imagesavealpha($cropped, true);
            }
            imagecopy($cropped, $thumb, 0, 0, (int) (($thumbW - $targetW) / 2), (int) (($thumbH - $targetH) / 2), $targetW, $targetH);
            imagedestroy($thumb);
            $thumb = $cropped;
            $thumbW = $targetW;
            $thumbH = $targetH;
        }

        $this->stripMetadata($image, $ext);

        match ($ext) {
            'jpg', 'jpeg' => imagejpeg($thumb, $destPath, $quality),
            'png' => imagepng($thumb, $destPath, (int) round(9 - ($quality / 100) * 9)),
            'gif' => imagegif($thumb, $destPath),
            'webp' => imagewebp($thumb, $destPath, $quality),
            default => null,
        };

        imagedestroy($image);
        imagedestroy($thumb);

        $fileSize = file_exists($destPath) ? filesize($destPath) : null;

        MediaVariant::updateOrCreate(
            ['media_id' => $media->id, 'size_key' => $sizeKey],
            [
                'path' => $relativePath,
                'width' => $thumbW,
                'height' => $thumbH,
                'file_size' => $fileSize,
                'mime_type' => $media->mime_type,
            ]
        );
    }

    protected function generateWebp(Media $media, string $sourcePath, string $sizeKey, array $config, int $quality): void
    {
        $webpSizeKey = "{$sizeKey}_webp";
        $variantDir = dirname($media->path)."/{$webpSizeKey}";
        $filename = pathinfo($media->path, PATHINFO_FILENAME).'.webp';
        $destDir = Storage::disk('public')->path($variantDir);

        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destPath = "{$destDir}/{$filename}";
        $relativePath = "{$variantDir}/{$filename}";

        $existing = MediaVariant::where('media_id', $media->id)
            ->where('size_key', $webpSizeKey)
            ->first();

        if ($existing && Storage::disk('public')->exists($existing->path)) {
            return;
        }

        $sizeVariant = MediaVariant::where('media_id', $media->id)
            ->where('size_key', $sizeKey)
            ->first();

        if (! $sizeVariant) {
            return;
        }

        $variantSourcePath = Storage::disk('public')->path($sizeVariant->path);
        $ext = strtolower($media->extension);

        $image = $this->createImage($variantSourcePath, pathinfo($sizeVariant->path, PATHINFO_EXTENSION));
        if (! $image) {
            return;
        }

        imagewebp($image, $destPath, $quality);
        imagedestroy($image);

        $fileSize = file_exists($destPath) ? filesize($destPath) : null;

        MediaVariant::updateOrCreate(
            ['media_id' => $media->id, 'size_key' => $webpSizeKey],
            [
                'path' => $relativePath,
                'width' => $sizeVariant->width,
                'height' => $sizeVariant->height,
                'file_size' => $fileSize,
                'mime_type' => 'image/webp',
            ]
        );
    }

    protected function createImage(string $path, string $ext): \GdImage|false
    {
        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'gif' => @imagecreatefromgif($path),
            'webp' => @imagecreatefromwebp($path),
            default => false,
        };
    }

    protected function stripMetadata(\GdImage $image, string $ext): void
    {
        if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('imagecreatefromjpeg')) {
            return;
        }
    }

    protected function fitDimensions(int $srcW, int $srcH, ?int $maxW, ?int $maxH): array
    {
        if (! $maxW && ! $maxH) {
            return [$srcW, $srcH];
        }

        if ($maxW && ! $maxH) {
            $ratio = $maxW / $srcW;

            return [$maxW, (int) round($srcH * $ratio)];
        }

        if (! $maxW && $maxH) {
            $ratio = $maxH / $srcH;

            return [(int) round($srcW * $ratio), $maxH];
        }

        $ratioW = $maxW / $srcW;
        $ratioH = $maxH / $srcH;
        $ratio = min($ratioW, $ratioH);

        return [(int) round($srcW * $ratio), (int) round($srcH * $ratio)];
    }

    protected function getDimensions(string $path): array
    {
        $size = @getimagesize($path);

        return $size ? [$size[0], $size[1]] : [null, null];
    }
}
