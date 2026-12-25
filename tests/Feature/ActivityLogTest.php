<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_updating_a_model_creates_an_activity_log_entry(): void
    {
        $department = Department::factory()->create(['description' => 'Original']);

        $department->update(['description' => 'Changed']);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Department::class,
            'subject_id' => $department->id,
            'description' => 'updated',
        ]);

        $activity = Activity::where('subject_id', $department->id)->where('event', 'updated')->latest('id')->first();
        $this->assertSame('Changed', $activity->attribute_changes->get('attributes')['description']);
        $this->assertSame('Original', $activity->attribute_changes->get('old')['description']);
    }

    public function test_only_administrator_can_view_the_audit_log(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Administrator');

        $viewer = User::factory()->create();
        $viewer->assignRole('Read Only');

        $this->actingAs($admin)->get(route('activity-log.index'))->assertOk();
        $this->actingAs($viewer)->get(route('activity-log.index'))->assertForbidden();
    }
}
