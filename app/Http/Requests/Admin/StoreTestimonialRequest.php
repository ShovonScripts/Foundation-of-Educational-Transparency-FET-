<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create', Testimonial::class);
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
        ];
    }
}
