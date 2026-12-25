<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetQrCodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_any_authenticated_user_can_view_an_assets_qr_code(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');
        $asset = Asset::factory()->create();

        $response = $this->actingAs($user)->get(route('assets.qr-code', $asset));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    public function test_guest_cannot_view_an_assets_qr_code(): void
    {
        $asset = Asset::factory()->create();

        $this->get(route('assets.qr-code', $asset))->assertRedirect(route('login'));
    }
}
