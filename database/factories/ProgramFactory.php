<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    protected $model = Program::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'short_description' => $this->faker->paragraph,
            'description' => $this->faker->paragraphs(3, true),
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
            'view_count' => 0,
        ];
    }
}
