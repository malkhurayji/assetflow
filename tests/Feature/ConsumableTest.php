<?php

namespace Tests\Feature;

use App\Models\Consumable;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsumableTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_is_low_stock_when_quantity_at_or_below_minimum(): void
    {
        $lowStock = Consumable::factory()->create(['current_quantity' => 2, 'minimum_quantity' => 10]);
        $healthy = Consumable::factory()->create(['current_quantity' => 50, 'minimum_quantity' => 10]);

        $this->assertTrue($lowStock->isLowStock());
        $this->assertFalse($healthy->isLowStock());
    }

    public function test_it_technician_can_create_a_consumable(): void
    {
        $user = User::factory()->create();
        $user->assignRole('IT Technician');

        $response = $this->actingAs($user)->post(route('consumables.store'), [
            'item_name' => 'USB Cable',
            'sku' => 'SKU-00001',
            'current_quantity' => 5,
            'minimum_quantity' => 10,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('consumables', ['sku' => 'SKU-00001']);
    }

    public function test_read_only_user_cannot_create_a_consumable(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');

        $this->actingAs($user)
            ->get(route('consumables.create'))
            ->assertForbidden();
    }

    public function test_sku_must_be_unique(): void
    {
        $user = User::factory()->create();
        $user->assignRole('IT Technician');
        Consumable::factory()->create(['sku' => 'DUPLICATE-SKU']);

        $response = $this->actingAs($user)->post(route('consumables.store'), [
            'item_name' => 'Another Item',
            'sku' => 'DUPLICATE-SKU',
            'current_quantity' => 1,
            'minimum_quantity' => 1,
        ]);

        $response->assertSessionHasErrors('sku');
    }
}
