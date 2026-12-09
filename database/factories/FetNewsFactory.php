<?php

namespace Database\Factories;

use App\Models\FetNews;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FetNewsFactory extends Factory
{
    protected $model = FetNews::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'excerpt' => $this->faker->paragraph,
            'content' => $this->faker->paragraphs(3, true),
            'news_source' => $this->faker->company,
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
            'view_count' => 0,
        ];
    }
}
