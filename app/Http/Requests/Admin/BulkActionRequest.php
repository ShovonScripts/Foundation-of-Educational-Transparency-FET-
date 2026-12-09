<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BulkActionRequest extends FormRequest
{
    public function prepareForValidation(): void
    {
        $ids = $this->input('ids');

        if (is_string($ids)) {
            $decoded = json_decode($ids, true);

            if (is_array($decoded)) {
                $this->merge(['ids' => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ];
    }
}
