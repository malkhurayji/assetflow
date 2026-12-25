<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAssetTest extends TestCase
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

    protected function readOnlyUser(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');

        return $user;
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/assets')->assertUnauthorized();
    }

    public function test_authenticated_user_can_list_assets(): void
    {
        Asset::factory()->count(3)->create();
        $token = $this->technician()->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/assets');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_technician_can_create_asset_via_api(): void
    {
        $token = $this->technician()->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/assets', ['asset_tag' => 'AST-API-1', 'status' => 'available']);

        $response->assertCreated();
        $this->assertDatabaseHas('assets', ['asset_tag' => 'AST-API-1']);
    }

    public function test_read_only_user_cannot_create_asset_via_api(): void
    {
        $token = $this->readOnlyUser()->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/assets', ['asset_tag' => 'AST-API-2', 'status' => 'available']);

        $response->assertForbidden();
    }

    public function test_read_only_user_cannot_delete_asset_via_api(): void
    {
        $asset = Asset::factory()->create();
        $token = $this->readOnlyUser()->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/assets/{$asset->id}")
            ->assertForbidden();
    }

    public function test_revoked_token_is_rejected(): void
    {
        $user = $this->technician();
        $token = $user->createToken('test');

        $token->accessToken->delete();

        $this->withHeader('Authorization', "Bearer {$token->plainTextToken}")
            ->getJson('/api/assets')
            ->assertUnauthorized();
    }
}
