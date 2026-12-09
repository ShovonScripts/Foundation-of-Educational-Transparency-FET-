<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Services\SettingsService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('settings.update');
    }

    public function rules(): array
    {
        $service = app(SettingsService::class);
        $rules = [];

        foreach ($service->definitions() as $key => $def) {
            $rules['settings.'.$key] = $def['rules'] ?? 'nullable|string';
        }

        return $rules;
    }

    public function messages(): array
    {
        $service = app(SettingsService::class);
        $messages = [];

        foreach ($service->definitions() as $key => $def) {
            $label = $def['label'] ?? $key;
            $ruleKey = 'settings.'.$key;
            $messages["{$ruleKey}.required"] = "{$label} is required.";
            $messages["{$ruleKey}.email"] = "{$label} must be a valid email address.";
            $messages["{$ruleKey}.url"] = "{$label} must be a valid URL.";
            $messages["{$ruleKey}.image"] = "{$label} must be an image file.";
            $messages["{$ruleKey}.mimes"] = "{$label} must be a valid image type.";
            $messages["{$ruleKey}.max"] = "{$label} must not exceed :max KB.";
        }

        return $messages;
    }
}
