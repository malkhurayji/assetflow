<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'IT', 'Finance', 'HR', 'Engineering', 'Marketing', 'Operations', 'Administration',
            ]),
            'code' => fake()->unique()->lexify('???'),
            'description' => fake()->sentence(),
        ];
    }
}
