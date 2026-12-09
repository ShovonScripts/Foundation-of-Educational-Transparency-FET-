<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Services\ImageProcessor;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResponsiveImagesTest extends TestCase
{
    use RefreshDatabase;

    protected array $cleanupMedia = [];

    protected function tearDown(): void
    {
        foreach ($this->cleanupMedia as $media) {
            foreach ($media->variants()->pluck('path') as $variantPath) {
                Storage::disk('public')->delete($variantPath);
            }

            Storage::disk('public')->delete($media->path);
        }

        Storage::disk('public')->deleteDirectory('responsivetest');

        parent::tearDown();
    }

    protected function makeTestImage(string $path): Media
    {
        $absolute = Storage::disk('public')->path($path);
        $dir = dirname($absolute);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $image = imagecreatetruecolor(1600, 900);
        imagejpeg($image, $absolute, 90);
        imagedestroy($image);

        $media = Media::create([
            'name' => 'photo',
            'original_name' => basename($path),
            'path' => $path,
            'type' => 'image',
            'mime_type' => 'image/jpeg',
            'extension' => 'jpg',
            'size' => filesize($absolute),
            'width' => 1600,
            'height' => 900,
            'alt_text' => 'Media alt',
        ]);

        app(ImageProcessor::class)->process($media);

        $this->cleanupMedia[] = $media;

        return $media;
    }

    public function test_media_service_generates_variants_on_image_upload(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg', 1600, 900);

        $path = app(MediaService::class)->store($file);

        $media = Media::where('path', $path)->first();

        $this->assertNotNull($media, 'A Media record should be created for image uploads');

        $this->cleanupMedia[] = $media;

        $keys = $media->variants()->pluck('size_key')->sort()->values()->all();

        $this->assertContains('original', $keys);
        $this->assertContains('thumbnail', $keys);
        $this->assertContains('medium', $keys);
        $this->assertContains('large', $keys);
        $this->assertContains('thumbnail_webp', $keys);
        $this->assertContains('medium_webp', $keys);
        $this->assertContains('large_webp', $keys);

        $this->assertTrue(Storage::disk('public')->exists($path));
        $thumbnail = $media->variants()->where('size_key', 'thumbnail')->first();
        $this->assertTrue(Storage::disk('public')->exists($thumbnail->path));
        $this->assertSame(150, $thumbnail->width);
    }

    public function test_x_image_builds_srcset_from_storage_path(): void
    {
        $this->makeTestImage('responsivetest/photo.jpg');

        $html = $this->blade('<x-image src="responsivetest/photo.jpg" alt="A photo" sizes="(max-width: 640px) 100vw, 50vw" />');

        $this->assertStringContainsString('<picture>', $html);
        $this->assertStringContainsString('type="image/webp"', $html);
        $this->assertStringContainsString('srcset=', $html);
        $this->assertStringContainsString('alt="A photo"', $html);
        $this->assertStringContainsString('/storage/responsivetest/thumbnail/photo.jpg 150w', $html);
        $this->assertStringContainsString('/storage/responsivetest/medium/photo.jpg 640w', $html);
        $this->assertStringContainsString('/storage/responsivetest/large/photo.jpg 1200w', $html);
        $this->assertStringContainsString('sizes="(max-width: 640px) 100vw, 50vw"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
    }

    public function test_x_image_keeps_external_url_as_plain_img(): void
    {
        $html = $this->blade('<x-image src="https://img.youtube.com/vi/abc/hqdefault.jpg" alt="Video thumb" />');

        $this->assertStringNotContainsString('<picture>', $html);
        $this->assertStringNotContainsString('srcset', $html);
        $this->assertStringContainsString('alt="Video thumb"', $html);
        $this->assertStringContainsString('https://img.youtube.com/vi/abc/hqdefault.jpg', $html);
    }

    public function test_x_image_builds_srcset_from_media_model(): void
    {
        $this->makeTestImage('responsivetest/photo.jpg');

        $media = Media::where('path', 'responsivetest/photo.jpg')->first();

        $html = $this->blade('<x-image :media="$media" class="w-full" />', ['media' => $media]);

        $this->assertStringContainsString('<picture>', $html);
        $this->assertStringContainsString('alt="Media alt"', $html);
        $this->assertStringContainsString('class="w-full"', $html);
        $this->assertStringContainsString('150w', $html);
        $this->assertStringContainsString('640w', $html);
        $this->assertStringContainsString('1200w', $html);
    }
}
