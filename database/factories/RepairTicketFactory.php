<?php

namespace Database\Factories;

use App\Enums\RepairStatus;
use App\Models\Asset;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class RepairTicketFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(RepairStatus::cases());

        return [
            'asset_id' => Asset::factory(),
            'vendor_id' => Vendor::factory(),
            'reported_by' => User::factory(),
            'status' => $status,
            'issue' => fake()->sentence(),
            'diagnosis' => fake()->optional()->sentence(),
            'resolution' => $status->isClosed() ? fake()->sentence() : null,
            'cost' => fake()->optional(0.5)->randomFloat(2, 20, 600),
            'closed_at' => $status->isClosed() ? fake()->dateTimeBetween('-3 months', 'now') : null,
        ];
    }
}
