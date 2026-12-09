<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('testimonial'));
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'photo' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'remove_photo' => 'boolean',
        ];
    }
}
