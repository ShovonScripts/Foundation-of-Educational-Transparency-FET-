<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\PenArticle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', PenArticle::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pen_articles,slug',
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
        ];
    }
}
