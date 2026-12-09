<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('program'));
    }

    public function rules(): array
    {
        $image = ['file', 'image', 'max:1024'];

        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('programs', 'slug')->ignore($this->route('program')),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'thumbnail' => ['nullable', Rule::when($this->hasFile('thumbnail'), $image, ['string', 'max:255'])],
            'icon' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'og_image' => ['nullable', Rule::when($this->hasFile('og_image'), $image, ['string', 'max:255'])],
            'canonical_url' => 'nullable|url|max:255',
            'remove_thumbnail' => 'boolean',
            'remove_og_image' => 'boolean',
        ];
    }
}
