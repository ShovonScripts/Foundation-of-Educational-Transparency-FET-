<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Media;
use App\Services\ImageProcessor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BackfillMediaVariants extends Command
{
    protected $signature = 'images:backfill
                            {--force : Regenerate variants even if a Media record already exists}';

    protected $description = 'Register existing uploaded images in the media library and generate responsive variants';

    protected array $variantDirs = ['thumbnail', 'medium', 'large', 'thumbnail_webp', 'medium_webp', 'large_webp'];

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $images = collect($disk->allFiles())
            ->filter(fn (string $path): bool => $this->isProcessableImage($path, $disk));

        $this->info("Found {$images->count()} image file(s) to process.");

        if ($images->isEmpty()) {
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($images->count());
        $bar->start();

        $created = 0;

        foreach ($images as $path) {
            $absolute = $disk->path($path);

            $media = Media::where('path', $path)->first();

            if (! $media) {
                $dim = @getimagesize($absolute);
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                $media = Media::create([
                    'name' => pathinfo($path, PATHINFO_FILENAME),
                    'original_name' => basename($path),
                    'path' => $path,
                    'type' => 'image',
                    'mime_type' => File::mimeType($absolute),
                    'extension' => $extension,
                    'size' => File::size($absolute),
                    'width' => $dim ? $dim[0] : null,
                    'height' => $dim ? $dim[1] : null,
                    'folder' => explode('/', $path, 2)[0] ?? null,
                ]);

                $created++;
            }

            app(ImageProcessor::class)->process($media);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Registered {$created} new media record(s). Variants generated for {$images->count()} image(s).");

        return self::SUCCESS;
    }

    protected function isProcessableImage(string $path, $disk): bool
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return false;
        }

        $segments = explode('/', $path);

        return ! array_intersect($segments, $this->variantDirs);
    }
}
