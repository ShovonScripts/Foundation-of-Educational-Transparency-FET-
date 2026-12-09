<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'designation' => $this->faker->jobTitle,
            'organization' => $this->faker->company,
            'quote' => $this->faker->paragraph,
            'photo' => $this->faker->imageUrl(100, 100, 'people'),
            'status' => 'published',
            'featured' => false,
            'sort_order' => 0,
        ];
    }
}
