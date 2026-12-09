<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\ResourceCategory;
use Illuminate\Foundation\Http\FormRequest;

class StoreResourceCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', ResourceCategory::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:resource_categories,slug',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ];
    }
}
