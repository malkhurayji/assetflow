<?php

namespace Database\Factories;

use App\Enums\AssetStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssetFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['Laptop', 'Desktop', 'Monitor', 'Printer', 'Server', 'Phone', 'Tablet', 'Networking'];
        $manufacturers = ['Dell', 'HP', 'Lenovo', 'Apple', 'Cisco', 'Samsung'];
        $purchaseDate = fake()->dateTimeBetween('-4 years', '-1 month');
        $status = fake()->randomElement(AssetStatus::cases());

        return [
            'asset_tag' => 'AST-' . fake()->unique()->numerify('######'),
            'serial_number' => strtoupper(fake()->unique()->bothify('SN########')),
            'hostname' => fake()->unique()->domainWord() . '-pc',
            'device_name' => fake()->words(2, true),
            'category' => fake()->randomElement($categories),
            'manufacturer' => fake()->randomElement($manufacturers),
            'model' => fake()->bothify('Model-####'),
            'cpu' => fake()->randomElement(['Intel i5', 'Intel i7', 'Intel i9', 'AMD Ryzen 5', 'AMD Ryzen 7']),
            'ram' => fake()->randomElement(['8GB', '16GB', '32GB', '64GB']),
            'storage' => fake()->randomElement(['256GB SSD', '512GB SSD', '1TB SSD', '2TB HDD']),
            'gpu' => fake()->randomElement(['Integrated', 'NVIDIA RTX 3060', 'NVIDIA RTX 4070', 'AMD Radeon']),
            'operating_system' => fake()->randomElement(['Windows 11 Pro', 'Windows 10 Pro', 'macOS Sonoma', 'Ubuntu 22.04']),
            'mac_address' => fake()->macAddress(),
            'ip_address' => fake()->localIpv4(),
            'purchase_date' => $purchaseDate,
            'purchase_cost' => fake()->randomFloat(2, 300, 3500),
            'vendor_id' => Vendor::factory(),
            'warranty_expiration' => fake()->dateTimeBetween($purchaseDate, '+3 years'),
            'status' => $status,
            'assigned_employee_id' => $status === AssetStatus::Assigned ? Employee::factory() : null,
            'department_id' => Department::factory(),
            'building' => fake()->randomElement(['HQ', 'Building A', 'Building B', 'Warehouse']),
            'floor' => (string) fake()->numberBetween(1, 8),
            'room' => fake()->bothify('Room-##'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
