<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGalleryAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('galleryAlbum'));
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('gallery_albums', 'slug')->ignore($this->route('galleryAlbum')),
            ],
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
            'remove_cover_image' => 'boolean',
        ];
    }
}
