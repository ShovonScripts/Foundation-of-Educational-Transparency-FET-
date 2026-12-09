<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('update', $this->route('partner'));
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'logo' => ['nullable', Rule::when($this->hasFile('logo'), ['file', 'image', 'max:4096'], ['string', 'max:500'])],
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'type' => 'nullable|in:sponsor,partner,collaborator,affiliate,media',
            'status' => 'nullable|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'remove_logo' => 'boolean',
        ];
    }
}
