<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SettingsService
{
    protected array $definitions;

    protected array $groups;

    public function __construct()
    {
        $this->definitions = config('settings.settings', []);
        $this->groups = config('settings.groups', []);
    }

    public function boot(): void
    {
        try {
            $settings = $this->all();
        } catch (\Exception $e) {
            Log::warning('SettingsService::boot failed to load settings: '.$e->getMessage());

            return;
        }

        foreach ($settings as $key => $value) {
            if ($value === null) {
                $existing = config('fet.'.$key);

                if ($existing !== null) {
                    continue;
                }
            }

            config(['fet.'.$key => $value]);
        }
    }

    public function definitions(): array
    {
        return $this->definitions;
    }

    public function groups(): array
    {
        return $this->groups;
    }

    public function definition(string $key): ?array
    {
        return $this->definitions[$key] ?? null;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return config('fet.'.$key, $default);
    }

    public function getDefault(string $key): mixed
    {
        return $this->definitions[$key]['default'] ?? null;
    }

    public function set(string $key, mixed $value, ?string $group = null, ?string $type = null): void
    {
        $def = $this->definition($key);
        $group ??= $def['group'] ?? $this->guessGroup($key);
        $type ??= $def['type'] ?? $this->guessType($value);

        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                'group' => $group,
                'type' => $type,
            ]
        );

        $configKey = 'fet.'.$key;
        config([$configKey => $value]);

        Cache::forget('fet_settings_all');
    }

    public function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->set($key, $value);
        }
    }

    public function all(): array
    {
        return Cache::remember('fet_settings_all', 3600, function () {
            $settings = Setting::all()->keyBy('key');
            $result = [];

            foreach ($this->definitions as $key => $def) {
                $db = $settings->get($key);
                $result[$key] = $db
                    ? $this->castValue($db->value, $db->type)
                    : ($def['default'] ?? null);
            }

            return $result;
        });
    }

    public function group(string $group): array
    {
        $all = $this->all();
        $result = [];

        foreach ($this->definitions as $key => $def) {
            if (($def['group'] ?? $this->guessGroup($key)) === $group) {
                $result[$key] = $all[$key] ?? $def['default'] ?? null;
            }
        }

        return $result;
    }

    public function search(string $query): array
    {
        $query = strtolower($query);
        $results = [];

        foreach ($this->definitions as $key => $def) {
            $label = strtolower($def['label'] ?? '');
            $desc = strtolower($def['description'] ?? '');
            if (str_contains($key, $query) || str_contains($label, $query) || str_contains($desc, $query)) {
                $results[$key] = $def;
            }
        }

        return $results;
    }

    public function export(): array
    {
        $settings = Setting::all()->keyBy('key');
        $data = [];

        foreach ($this->definitions as $key => $def) {
            $db = $settings->get($key);
            $data[$key] = [
                'value' => $db ? $this->castValue($db->value, $db->type) : ($def['default'] ?? null),
                'group' => $def['group'],
                'type' => $def['type'],
                'label' => $def['label'],
            ];
        }

        return [
            'exported_at' => now()->toIso8601String(),
            'exported_by' => request()->user()?->email ?? 'system',
            'count' => count($data),
            'settings' => $data,
        ];
    }

    public function import(array $data): array
    {
        $imported = 0;
        $skipped = 0;
        $errors = [];

        $payload = $data['settings'] ?? $data;

        foreach ($payload as $key => $item) {
            if (! isset($this->definitions[$key])) {
                $skipped++;

                continue;
            }

            $value = $item['value'] ?? $item ?? null;

            try {
                $this->set($key, $value);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "{$key}: {$e->getMessage()}";
            }
        }

        Cache::forget('fet_settings_all');

        return [
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    public function resetGroup(string $group): int
    {
        $count = 0;

        foreach ($this->definitions as $key => $def) {
            if ($def['group'] !== $group) {
                continue;
            }

            $default = $def['default'] ?? null;
            $this->set($key, $default);
            $count++;
        }

        Cache::forget('fet_settings_all');

        return $count;
    }

    public function resetAll(): int
    {
        $count = 0;

        foreach ($this->definitions as $key => $def) {
            $default = $def['default'] ?? null;
            $this->set($key, $default);
            $count++;
        }

        Cache::forget('fet_settings_all');

        return $count;
    }

    public function imageUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::url($path);
    }

    public function handleImageUpload(UploadedFile $file, string $key): string
    {
        $old = Setting::where('key', $key)->value('value');

        if ($old && Storage::exists($old)) {
            Storage::delete($old);
        }

        return app(MediaService::class)->store($file);
    }

    public function deleteImage(string $key): void
    {
        $path = Setting::where('key', $key)->value('value');

        if ($path && Storage::exists($path)) {
            Storage::delete($path);
        }

        $this->set($key, '');
    }

    protected function castValue(mixed $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'number' => is_numeric($value) ? (int) $value : 0,
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            default => $value,
        };
    }

    protected function guessGroup(string $key): string
    {
        $parts = explode('.', $key);

        return $parts[0] ?? 'general';
    }

    protected function guessType(mixed $value): string
    {
        if (is_bool($value)) {
            return 'boolean';
        }

        if (is_int($value)) {
            return 'number';
        }

        return 'string';
    }
}
