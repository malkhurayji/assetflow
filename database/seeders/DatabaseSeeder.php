<?php

namespace Database\Seeders;

use App\Enums\AssetStatus;
use App\Enums\Role as RoleEnum;
use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Consumable;
use App\Models\Department;
use App\Models\Employee;
use App\Models\MaintenanceRecord;
use App\Models\RepairTicket;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $users = [
            ['name' => 'Demo Administrator', 'email' => 'admin@assetflow.test', 'role' => RoleEnum::Administrator],
            ['name' => 'Demo Technician', 'email' => 'tech@assetflow.test', 'role' => RoleEnum::ItTechnician],
            ['name' => 'Demo Manager', 'email' => 'manager@assetflow.test', 'role' => RoleEnum::Manager],
            ['name' => 'Demo Viewer', 'email' => 'viewer@assetflow.test', 'role' => RoleEnum::ReadOnly],
        ];

        foreach ($users as $user) {
            User::factory()->create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => bcrypt('password'),
            ])->assignRole($user['role']->value);
        }

        $technician = User::where('email', 'tech@assetflow.test')->first();

        $departments = collect([
            ['name' => 'IT', 'code' => 'IT'],
            ['name' => 'Finance', 'code' => 'FIN'],
            ['name' => 'HR', 'code' => 'HR'],
            ['name' => 'Engineering', 'code' => 'ENG'],
            ['name' => 'Marketing', 'code' => 'MKT'],
            ['name' => 'Operations', 'code' => 'OPS'],
            ['name' => 'Administration', 'code' => 'ADM'],
        ])->map(fn ($department) => Department::create($department));

        $vendors = Vendor::factory(6)->create();

        $employees = $departments->flatMap(
            fn ($department) => Employee::factory(random_int(3, 6))->create(['department_id' => $department->id])
        );

        $assets = Asset::factory(120)->create([
            'department_id' => fn () => $departments->random()->id,
            'vendor_id' => fn () => $vendors->random()->id,
            'assigned_employee_id' => null,
        ])->each(function (Asset $asset) use ($employees) {
            if ($asset->status === AssetStatus::Assigned) {
                $asset->update(['assigned_employee_id' => $employees->random()->id]);
            }
        });

        $assets->random(40)->each(function (Asset $asset) use ($technician) {
            MaintenanceRecord::factory(random_int(1, 3))->create([
                'asset_id' => $asset->id,
                'technician_id' => $technician->id,
            ]);
        });

        $assets->random(15)->each(function (Asset $asset) use ($vendors, $technician) {
            RepairTicket::factory()->create([
                'asset_id' => $asset->id,
                'vendor_id' => $vendors->random()->id,
                'reported_by' => $technician->id,
            ]);
        });

        $assets->random(20)->each(function (Asset $asset) use ($technician) {
            AssetMovement::factory(random_int(1, 2))->create([
                'asset_id' => $asset->id,
                'performed_by' => $technician->id,
            ]);
        });

        Consumable::factory(20)->create([
            'vendor_id' => fn () => $vendors->random()->id,
        ]);
    }
}
