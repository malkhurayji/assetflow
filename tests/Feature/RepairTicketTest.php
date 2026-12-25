<?php

namespace Tests\Feature;

use App\Enums\AssetStatus;
use App\Enums\RepairStatus;
use App\Models\Asset;
use App\Models\RepairTicket;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepairTicketTest extends TestCase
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

    public function test_opening_a_repair_ticket_flips_asset_status_to_repair(): void
    {
        $technician = $this->technician();
        $asset = Asset::factory()->create(['status' => AssetStatus::Available]);

        $this->actingAs($technician)->post(route('assets.repair-tickets.store', $asset), [
            'status' => RepairStatus::Open->value,
            'issue' => 'Will not power on',
        ])->assertRedirect();

        $this->assertSame(AssetStatus::Repair, $asset->fresh()->status);
        $this->assertDatabaseHas('repair_tickets', [
            'asset_id' => $asset->id,
            'issue' => 'Will not power on',
            'status' => RepairStatus::Open->value,
        ]);
    }

    public function test_closing_a_repair_ticket_reverts_asset_to_available(): void
    {
        $technician = $this->technician();
        $asset = Asset::factory()->create(['status' => AssetStatus::Repair]);
        $ticket = RepairTicket::factory()->create([
            'asset_id' => $asset->id,
            'status' => RepairStatus::Open,
        ]);

        $this->actingAs($technician)->put(route('assets.repair-tickets.update', [$asset, $ticket]), [
            'status' => RepairStatus::Completed->value,
            'issue' => $ticket->issue,
            'resolution' => 'Replaced PSU',
        ])->assertRedirect();

        $this->assertSame(AssetStatus::Available, $asset->fresh()->status);
        $this->assertSame(RepairStatus::Completed, $ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->closed_at);
    }

    public function test_read_only_user_cannot_open_a_repair_ticket(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');
        $asset = Asset::factory()->create();

        $this->actingAs($user)
            ->post(route('assets.repair-tickets.store', $asset), [
                'status' => RepairStatus::Open->value,
                'issue' => 'Should be blocked',
            ])
            ->assertForbidden();
    }
}
