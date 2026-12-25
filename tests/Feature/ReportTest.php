<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use App\Services\ReportService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function readOnlyUser(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Read Only');

        return $user;
    }

    public function test_reports_index_lists_the_full_catalog(): void
    {
        $response = $this->actingAs($this->readOnlyUser())->get(route('reports.index'));

        $response->assertOk();
        foreach (ReportService::catalog() as $title) {
            $response->assertSee($title);
        }
    }

    public function test_every_report_key_renders_successfully(): void
    {
        Asset::factory()->count(3)->create();
        $user = $this->readOnlyUser();

        foreach (array_keys(ReportService::catalog()) as $key) {
            $this->actingAs($user)
                ->get(route('reports.show', $key))
                ->assertOk();
        }
    }

    public function test_unknown_report_key_returns_404(): void
    {
        $this->actingAs($this->readOnlyUser())
            ->get(route('reports.show', 'not-a-real-report'))
            ->assertNotFound();
    }

    public function test_pdf_export_downloads_a_pdf(): void
    {
        Asset::factory()->count(2)->create();

        $response = $this->actingAs($this->readOnlyUser())
            ->get(route('reports.pdf', 'warranty'));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_excel_export_downloads_a_spreadsheet(): void
    {
        Asset::factory()->count(2)->create();

        $response = $this->actingAs($this->readOnlyUser())
            ->get(route('reports.excel', 'warranty'));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('Content-Type'));
    }
}
