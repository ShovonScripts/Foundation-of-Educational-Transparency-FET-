<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\GalleryAlbum;
use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', GalleryAlbum::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_albums,slug',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string|max:255',
            'gallery_captions' => 'nullable|array',
            'gallery_captions.*' => 'nullable|string|max:255',
            'gallery_alt_texts' => 'nullable|array',
            'gallery_alt_texts.*' => 'nullable|string|max:255',
        ];
    }
}
