<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetMovementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_recording_a_movement_updates_asset_location_and_creates_history_entry(): void
    {
        $technician = User::factory()->create();
        $technician->assignRole('IT Technician');

        $oldDepartment = Department::factory()->create(['name' => 'Finance']);
        $newDepartment = Department::factory()->create(['name' => 'IT']);

        $asset = Asset::factory()->create([
            'department_id' => $oldDepartment->id,
            'building' => 'Building A',
            'floor' => '1',
            'room' => 'Room-01',
        ]);

        $this->actingAs($technician)->post(route('assets.movements.store', $asset), [
            'department_id' => $newDepartment->id,
            'building' => 'HQ',
            'floor' => '2',
            'room' => 'Room-05',
            'moved_at' => now()->format('Y-m-d'),
            'reason' => 'Department transfer',
        ])->assertRedirect();

        $asset->refresh();
        $this->assertSame($newDepartment->id, $asset->department_id);
        $this->assertSame('HQ', $asset->building);

        $this->assertDatabaseHas('asset_movements', [
            'asset_id' => $asset->id,
            'to_location' => $asset->locationLabel(),
            'reason' => 'Department transfer',
        ]);
    }

    public function test_manager_cannot_record_a_movement(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Manager');
        $asset = Asset::factory()->create();

        $this->actingAs($user)
            ->post(route('assets.movements.store', $asset), [
                'moved_at' => now()->format('Y-m-d'),
            ])
            ->assertForbidden();
    }
}
