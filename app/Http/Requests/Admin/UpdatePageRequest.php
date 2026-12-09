<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('page'));
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('pages')->ignore($pageId)->whereNull('deleted_at')],
            'content' => ['nullable', 'string'],
            'template' => ['required', 'string', 'max:100', Rule::in(['default', 'full-width', 'landing', 'blank'])],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:4096'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'remove_og_image' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The page title is required.',
            'slug.unique' => 'This slug is already in use.',
            'og_image.image' => 'The featured image must be an image file.',
            'og_image.max' => 'The featured image must not exceed 4MB.',
        ];
    }
}
