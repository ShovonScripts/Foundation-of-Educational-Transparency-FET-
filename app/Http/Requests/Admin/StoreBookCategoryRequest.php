<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\BookCategory;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', BookCategory::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:book_categories,slug',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ];
    }
}
