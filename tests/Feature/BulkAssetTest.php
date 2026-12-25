<?php

namespace Tests\Feature;

use App\Enums\AssetStatus;
use App\Models\Asset;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkAssetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function technician(): User
    {
        $user = User::factory()->create();
        $user->assignRole('IT Technician');

        return $user;
    }

    public function test_technician_can_bulk_update_status(): void
    {
        $assets = Asset::factory()->count(3)->create(['status' => AssetStatus::Available]);

        $this->actingAs($this->technician())->post(route('assets.bulk'), [
            'action' => 'update-status',
            'ids' => $assets->pluck('id')->toArray(),
            'status' => AssetStatus::Retired->value,
        ])->assertRedirect(route('assets.index'));

        $this->assertSame(3, Asset::whereIn('id', $assets->pluck('id'))->where('status', AssetStatus::Retired)->count());
    }

    public function test_technician_can_bulk_update_department(): void
    {
        $assets = Asset::factory()->count(2)->create();
        $department = Department::factory()->create();

        $this->actingAs($this->technician())->post(route('assets.bulk'), [
            'action' => 'update-department',
            'ids' => $assets->pluck('id')->toArray(),
            'department_id' => $department->id,
        ])->assertRedirect();

        $this->assertSame(2, Asset::whereIn('id', $assets->pluck('id'))->where('department_id', $department->id)->count());
    }

    public function test_technician_can_bulk_assign_to_employee(): void
    {
        $assets = Asset::factory()->count(2)->create();
        $employee = Employee::factory()->create();

        $this->actingAs($this->technician())->post(route('assets.bulk'), [
            'action' => 'assign',
            'ids' => $assets->pluck('id')->toArray(),
            'employee_id' => $employee->id,
        ])->assertRedirect();

        $this->assertSame(2, Asset::whereIn('id', $assets->pluck('id'))->where('assigned_employee_id', $employee->id)->count());
    }

    public function test_technician_cannot_bulk_delete(): void
    {
        $assets = Asset::factory()->count(2)->create();

        $this->actingAs($this->technician())->post(route('assets.bulk'), [
            'action' => 'delete',
            'ids' => $assets->pluck('id')->toArray(),
        ])->assertForbidden();

        $this->assertSame(2, Asset::whereIn('id', $assets->pluck('id'))->count());
    }

    public function test_administrator_can_bulk_delete(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Administrator');
        $assets = Asset::factory()->count(2)->create();

        $this->actingAs($admin)->post(route('assets.bulk'), [
            'action' => 'delete',
            'ids' => $assets->pluck('id')->toArray(),
        ])->assertRedirect();

        foreach ($assets as $asset) {
            $this->assertSoftDeleted($asset);
        }
    }
}
