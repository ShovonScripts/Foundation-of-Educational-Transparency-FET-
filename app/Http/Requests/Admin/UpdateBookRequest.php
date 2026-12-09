<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('book'));
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('books', 'slug')->ignore($this->route('book')),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'cover_image' => ['nullable', Rule::when($this->hasFile('cover_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'pdf_file' => 'nullable|string|max:255',
            'buy_link' => 'nullable|url|max:500',
            'author_name' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'publication_year' => 'nullable|integer|digits:4',
            'page_count' => 'nullable|integer|min:1',
            'book_category_id' => 'nullable|integer|exists:book_categories,id',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'canonical_url' => 'nullable|url|max:255',
            'remove_cover_image' => 'boolean',
            'remove_og_image' => 'boolean',
        ];
    }
}
