<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFetVideoNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('fetVideoNews'));
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('fet_video_news', 'slug')->ignore($this->route('fetVideoNews')),
            ],
            'description' => 'nullable|string|max:1000',
            'youtube_url' => 'required|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
        ];
    }
}
