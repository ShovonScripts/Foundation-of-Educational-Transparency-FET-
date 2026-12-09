<?php

namespace Database\Factories;

use App\Models\PenArticle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenArticleFactory extends Factory
{
    protected $model = PenArticle::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'excerpt' => $this->faker->paragraph,
            'content' => $this->faker->paragraphs(3, true),
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
            'view_count' => 0,
        ];
    }
}
