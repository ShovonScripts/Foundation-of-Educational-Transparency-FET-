<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartnerFactory extends Factory
{
    protected $model = Partner::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'website_url' => $this->faker->url,
            'description' => $this->faker->paragraph,
            'type' => 'partner',
            'status' => 'active',
            'sort_order' => 0,
        ];
    }
}
