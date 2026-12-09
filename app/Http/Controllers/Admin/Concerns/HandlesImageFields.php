<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait HandlesImageFields
{
    /**
     * Resolve uploaded files, external URLs, or removal flags for image fields.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $fields
     * @return array<string, mixed>
     */
    protected function resolveImageFields(
        Request $request,
        array $data,
        array $fields,
        ?Model $existing = null,
    ): array {
        $media = app(MediaService::class);

        foreach ($fields as $field) {
            if ($request->boolean("remove_{$field}")) {
                $data[$field] = null;

                continue;
            }

            if ($request->hasFile($field)) {
                $data[$field] = $media->store($request->file($field));

                continue;
            }

            if ($existing && (! array_key_exists($field, $data) || $data[$field] === null || $data[$field] === '')) {
                unset($data[$field]);
            }
        }

        return $data;
    }
}
