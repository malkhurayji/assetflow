<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AssetImportExportTest extends TestCase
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

    public function test_technician_can_import_assets_from_csv(): void
    {
        $csv = "asset_tag,status,department,vendor\n"
            . "AST-CSV-1,available,IT,Acme Supplies\n"
            . "AST-CSV-2,available,Finance,Acme Supplies\n";

        $file = UploadedFile::fake()->createWithContent('assets.csv', $csv);

        $response = $this->actingAs($this->technician())
            ->post(route('assets.import'), ['file' => $file]);

        $response->assertRedirect(route('assets.index'));
        $this->assertDatabaseHas('assets', ['asset_tag' => 'AST-CSV-1']);
        $this->assertDatabaseHas('assets', ['asset_tag' => 'AST-CSV-2']);
        $this->assertDatabaseHas('departments', ['name' => 'IT']);
        $this->assertDatabaseHas('vendors', ['name' => 'Acme Supplies']);
    }

    public function test_invalid_rows_are_skipped_and_reported(): void
    {
        $csv = "asset_tag,status\n"
            . "AST-GOOD,available\n"
            . "AST-BAD,not-a-real-status\n";

        $file = UploadedFile::fake()->createWithContent('assets.csv', $csv);

        $response = $this->actingAs($this->technician())
            ->post(route('assets.import'), ['file' => $file]);

        $response->assertRedirect(route('assets.import-form'));
        $response->assertSessionHas('importFailures');
        $this->assertDatabaseHas('assets', ['asset_tag' => 'AST-GOOD']);
        $this->assertDatabaseMissing('assets', ['asset_tag' => 'AST-BAD']);
    }

    public function test_read_only_user_cannot_import(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');

        $csv = "asset_tag,status\nAST-BLOCKED,available\n";
        $file = UploadedFile::fake()->createWithContent('assets.csv', $csv);

        $this->actingAs($user)
            ->post(route('assets.import'), ['file' => $file])
            ->assertForbidden();
    }

    public function test_export_downloads_a_spreadsheet(): void
    {
        Asset::factory()->count(3)->create();
        $user = User::factory()->create();
        $user->assignRole('Read Only');

        $response = $this->actingAs($user)->get(route('assets.export'));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('Content-Type'));
    }
}
