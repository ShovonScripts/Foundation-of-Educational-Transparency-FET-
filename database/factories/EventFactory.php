<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'short_description' => $this->faker->paragraph,
            'description' => $this->faker->paragraphs(3, true),
            'venue' => $this->faker->address,
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(8),
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
            'view_count' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft', 'published_at' => null]);
    }
}
