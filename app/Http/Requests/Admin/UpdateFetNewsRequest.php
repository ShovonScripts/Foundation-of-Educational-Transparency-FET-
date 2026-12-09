<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFetNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('fetNews'));
    }

    public function messages(): array
    {
        return [
            'content.required_if' => 'Please write the full article content.',
            'source_url.required_if' => 'Please provide the external news URL.',
        ];
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('fet_news', 'slug')->ignore($this->route('fetNews')),
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string|required_if:is_external,0',
            'featured_image' => ['nullable', Rule::when($this->hasFile('featured_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'news_source' => 'nullable|string|max:255',
            'source_url' => 'nullable|url|max:500|required_if:is_external,1',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'is_external' => 'boolean',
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
