<?php

namespace Tests\Feature;

use App\Enums\AssetStatus;
use App\Models\Asset;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_any_authenticated_user_can_view_asset_index(): void
    {
        $user = $this->userWithRole('Read Only');
        Asset::factory()->count(3)->create();

        $this->actingAs($user)
            ->get(route('assets.index'))
            ->assertOk();
    }

    public function test_it_technician_can_create_an_asset(): void
    {
        $user = $this->userWithRole('IT Technician');

        $response = $this->actingAs($user)->post(route('assets.store'), [
            'asset_tag' => 'AST-000001',
            'status' => AssetStatus::Available->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('assets', ['asset_tag' => 'AST-000001']);
    }

    public function test_read_only_user_cannot_create_an_asset(): void
    {
        $user = $this->userWithRole('Read Only');

        $this->actingAs($user)
            ->get(route('assets.create'))
            ->assertForbidden();

        $response = $this->actingAs($user)->post(route('assets.store'), [
            'asset_tag' => 'AST-000002',
            'status' => AssetStatus::Available->value,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('assets', ['asset_tag' => 'AST-000002']);
    }

    public function test_manager_cannot_create_an_asset(): void
    {
        $user = $this->userWithRole('Manager');

        $this->actingAs($user)
            ->get(route('assets.create'))
            ->assertForbidden();
    }

    public function test_administrator_can_delete_an_asset(): void
    {
        $admin = $this->userWithRole('Administrator');
        $asset = Asset::factory()->create();

        $this->actingAs($admin)
            ->delete(route('assets.destroy', $asset))
            ->assertRedirect();

        $this->assertSoftDeleted($asset);
    }

    public function test_it_technician_cannot_delete_an_asset(): void
    {
        $user = $this->userWithRole('IT Technician');
        $asset = Asset::factory()->create();

        $this->actingAs($user)
            ->delete(route('assets.destroy', $asset))
            ->assertForbidden();

        $this->assertDatabaseHas('assets', ['id' => $asset->id, 'deleted_at' => null]);
    }
}
