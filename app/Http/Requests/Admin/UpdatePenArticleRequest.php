<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('pen_article'));
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('pen_articles', 'slug')->ignore($this->route('pen_article')),
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'featured_image' => ['nullable', Rule::when($this->hasFile('featured_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'pen_category_id' => 'nullable|integer|exists:pen_categories,id',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'canonical_url' => 'nullable|url|max:255',
            'remove_featured_image' => 'boolean',
            'remove_og_image' => 'boolean',
        ];
    }
}
