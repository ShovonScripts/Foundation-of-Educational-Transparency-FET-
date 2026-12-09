<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        Announcement::create([
            'content' => 'Registration is now open for our 2026 Annual Conference — Early Bird ends August 15!',
            'link' => 'https://example.com/conference',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Announcement::create([
            'content' => 'New research report: "State of Education Transparency in Bangladesh 2026" now available for download.',
            'link' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Announcement::create([
            'content' => 'Join our upcoming webinar on "Digital Transformation in Education" — July 30, 2026.',
            'link' => 'https://example.com/webinar',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $this->command->info('Demo announcements created successfully.');
    }
}
