<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\FetVideoNews;
use Illuminate\Foundation\Http\FormRequest;

class StoreFetVideoNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', FetVideoNews::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:fet_video_news,slug',
            'description' => 'nullable|string|max:1000',
            'youtube_url' => 'required|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'featured' => 'boolean',
            'published_at' => 'nullable|date',
        ];
    }
}
