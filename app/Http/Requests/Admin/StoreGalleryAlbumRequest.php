<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\GalleryAlbum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'cover_image' => ['nullable', Rule::when($this->hasFile('cover_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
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
