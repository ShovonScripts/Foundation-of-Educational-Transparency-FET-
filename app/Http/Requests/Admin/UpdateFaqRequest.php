<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('faq'));
    }

    public function rules(): array
    {
        return [
            'question' => 'required|string|max:500|unique:faqs,question,'.$this->route('faq')?->id,
            'answer' => 'required|string',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ];
    }
}
