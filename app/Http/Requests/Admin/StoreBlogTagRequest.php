<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\BlogTag;
use Illuminate\Foundation\Http\FormRequest;

class StoreBlogTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', BlogTag::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_tags,slug',
            'status' => 'required|in:active,inactive',
        ];
    }
}
