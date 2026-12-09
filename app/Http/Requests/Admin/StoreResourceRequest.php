<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Resource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', Resource::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:resources,slug',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'resource_category_id' => 'nullable|integer|exists:resource_categories,id',
            'file_path' => 'nullable|string|max:255',
            'file_type' => 'nullable|string|max:50',
            'file_size' => 'nullable|integer',
            'thumbnail' => ['nullable', Rule::when($this->hasFile('thumbnail'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'canonical_url' => 'nullable|url|max:255',
        ];
    }
}
