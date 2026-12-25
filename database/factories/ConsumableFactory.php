<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConsumableFactory extends Factory
{
    public function definition(): array
    {
        $min = fake()->numberBetween(5, 20);

        return [
            'item_name' => fake()->randomElement([
                'Mouse', 'Keyboard', 'HDMI Cable', 'USB Cable', 'Ethernet Cable',
                'Printer Toner', 'SSD', 'RAM', 'Adapters', 'DisplayPort Cable',
            ]),
            'sku' => 'SKU-' . fake()->unique()->numerify('#####'),
            'category' => fake()->randomElement(['Peripherals', 'Cables', 'Printing', 'Storage', 'Networking']),
            'current_quantity' => fake()->numberBetween(0, 60),
            'minimum_quantity' => $min,
            'maximum_quantity' => $min + fake()->numberBetween(20, 80),
            'vendor_id' => Vendor::factory(),
            'cost' => fake()->randomFloat(2, 2, 150),
        ];
    }
}
