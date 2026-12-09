<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('blog'));
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($this->route('blog')),
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'featured_image' => ['nullable', Rule::when($this->hasFile('featured_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'blog_category_id' => 'nullable|integer|exists:blog_categories,id',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'canonical_url' => 'nullable|url|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:255',
            'remove_featured_image' => 'boolean',
            'remove_og_image' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'tags.*.max' => 'Each tag must not exceed 255 characters.',
        ];
    }
}
