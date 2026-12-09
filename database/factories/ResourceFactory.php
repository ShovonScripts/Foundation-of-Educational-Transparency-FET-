<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'short_description' => $this->faker->paragraph,
            'description' => $this->faker->paragraphs(2, true),
            'file_type' => 'pdf',
            'file_size' => $this->faker->numberBetween(1000, 5000000),
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
            'download_count' => 0,
        ];
    }
}
