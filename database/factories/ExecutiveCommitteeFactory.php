<?php

namespace Database\Factories;

use App\Models\ExecutiveCommittee;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExecutiveCommitteeFactory extends Factory
{
    protected $model = ExecutiveCommittee::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'designation' => $this->faker->jobTitle,
            'bio' => $this->faker->paragraph,
            'email' => $this->faker->email,
            'status' => 'active',
            'sort_order' => 0,
        ];
    }
}
