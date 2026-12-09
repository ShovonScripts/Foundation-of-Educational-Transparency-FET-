<?php

namespace Database\Factories;

use App\Models\PenCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenCategoryFactory extends Factory
{
    protected $model = PenCategory::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'description' => $this->faker->sentence,
            'status' => 'active',
        ];
    }
}
