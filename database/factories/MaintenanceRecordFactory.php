<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'asset_id' => Asset::factory(),
            'technician_id' => User::factory(),
            'type' => fake()->randomElement([
                'RAM Upgrade', 'SSD Upgrade', 'Windows Reinstallation', 'Cleaning',
                'Battery Replacement', 'Screen Replacement', 'BIOS Update',
            ]),
            'description' => fake()->sentence(),
            'before_notes' => fake()->optional()->sentence(),
            'after_notes' => fake()->optional()->sentence(),
            'cost' => fake()->optional(0.6)->randomFloat(2, 10, 400),
            'performed_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
