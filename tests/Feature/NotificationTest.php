<?php

namespace Tests\Feature;

use App\Console\Commands\CheckAssetNotifications;
use App\Models\Asset;
use App\Models\Consumable;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Administrator');

        return $user;
    }

    public function test_creating_an_asset_notifies_admin_and_technician_staff(): void
    {
        $admin = $this->admin();
        $tech = User::factory()->create();
        $tech->assignRole('IT Technician');
        $readOnly = User::factory()->create();
        $readOnly->assignRole('Read Only');

        Asset::factory()->create(['asset_tag' => 'AST-NOTIFY-1']);

        $this->assertSame(1, $admin->fresh()->unreadNotifications->count());
        $this->assertSame(1, $tech->fresh()->unreadNotifications->count());
        $this->assertSame(0, $readOnly->fresh()->unreadNotifications->count());
    }

    public function test_assigning_an_asset_notifies_staff(): void
    {
        $admin = $this->admin();
        $asset = Asset::factory()->create();
        $admin->fresh()->unreadNotifications->markAsRead();

        $employee = Employee::factory()->create();
        $asset->update(['assigned_employee_id' => $employee->id]);

        $titles = $admin->fresh()->unreadNotifications->pluck('data.title');
        $this->assertTrue($titles->contains(fn ($title) => str_contains($title, 'Asset assigned')));
    }

    public function test_low_stock_consumable_triggers_notification(): void
    {
        $admin = $this->admin();
        Consumable::factory()->create(['current_quantity' => 1, 'minimum_quantity' => 10]);

        Artisan::call('assetflow:check-notifications');

        $titles = $admin->fresh()->unreadNotifications->pluck('data.title');
        $this->assertTrue($titles->contains(fn ($title) => str_contains($title, 'Low stock')));
    }

    public function test_check_notifications_command_is_idempotent(): void
    {
        $this->admin();
        Consumable::factory()->create(['current_quantity' => 1, 'minimum_quantity' => 10]);

        Artisan::call('assetflow:check-notifications');
        $countAfterFirst = \DB::table('notifications')->count();

        Artisan::call('assetflow:check-notifications');
        $countAfterSecond = \DB::table('notifications')->count();

        $this->assertGreaterThan(0, $countAfterFirst);
        $this->assertSame($countAfterFirst, $countAfterSecond);
    }

    public function test_mark_all_as_read_clears_unread_count(): void
    {
        $admin = $this->admin();
        Asset::factory()->count(3)->create();

        $this->assertGreaterThan(0, $admin->fresh()->unreadNotifications->count());

        $this->actingAs($admin)->post(route('notifications.read-all'))->assertRedirect();

        $this->assertSame(0, $admin->fresh()->unreadNotifications->count());
    }
}
