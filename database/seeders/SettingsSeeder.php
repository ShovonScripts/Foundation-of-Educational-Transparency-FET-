<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = config('settings.settings', []);

        $count = 0;

        foreach ($definitions as $key => $def) {
            $default = $def['default'] ?? null;
            $group = $def['group'] ?? 'general';
            $type = $def['type'] ?? 'string';
            $description = $def['description'] ?? null;

            Setting::firstOrCreate(
                ['key' => $key],
                [
                    'value' => is_bool($default) ? ($default ? '1' : '0') : (string) $default,
                    'group' => $group,
                    'type' => $type,
                    'description' => $description,
                ]
            );

            $count++;
        }

        $this->command?->info("Seeded {$count} settings.");
    }
}
