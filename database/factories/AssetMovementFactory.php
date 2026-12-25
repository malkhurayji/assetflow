<?php

namespace Database\Factories;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetMovementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'asset_id' => Asset::factory(),
            'performed_by' => User::factory(),
            'from_location' => fake()->randomElement(['Storage', 'IT', 'Finance', 'HR']),
            'to_location' => fake()->randomElement(['Storage', 'IT', 'Finance', 'HR', 'Repair Vendor']),
            'reason' => fake()->randomElement(['Reassignment', 'Department transfer', 'Sent for repair', 'Returned from repair']),
            'notes' => fake()->optional()->sentence(),
            'moved_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
