<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Support\Facades\Storage;

trait HasSeo
{
    public function getSeoData(): array
    {
        return [
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'og_image' => $this->og_image ? Storage::disk('public')->url($this->og_image) : null,
            'canonical_url' => $this->canonical_url,
        ];
    }

    public function getMetaTitle(): ?string
    {
        return $this->meta_title ?: $this->title;
    }
}
