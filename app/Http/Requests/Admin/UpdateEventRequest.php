<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('event'));
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('events', 'slug')->ignore($this->route('event')),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'thumbnail' => ['nullable', Rule::when($this->hasFile('thumbnail'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'venue' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:draft,published,cancelled,completed',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'canonical_url' => 'nullable|url|max:255',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string|max:255',
            'gallery_captions' => 'nullable|array',
            'gallery_captions.*' => 'nullable|string|max:255',
            'remove_thumbnail' => 'boolean',
            'remove_og_image' => 'boolean',
        ];
    }
}
