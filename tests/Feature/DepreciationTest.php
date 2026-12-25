<?php

namespace Tests\Feature;

use App\Models\Asset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepreciationTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_value_declines_over_time(): void
    {
        $asset = Asset::factory()->create([
            'purchase_cost' => 1000,
            'purchase_date' => now()->subYears(2),
        ]);

        $bookValue = $asset->currentBookValue();

        $this->assertNotNull($bookValue);
        $this->assertEqualsWithDelta(500, $bookValue, 5);
    }

    public function test_book_value_floors_at_zero_past_useful_life(): void
    {
        $asset = Asset::factory()->create([
            'purchase_cost' => 1000,
            'purchase_date' => now()->subYears(20),
        ]);

        $this->assertSame(0.0, $asset->currentBookValue());
    }

    public function test_book_value_is_null_without_purchase_data(): void
    {
        $asset = Asset::factory()->create([
            'purchase_cost' => null,
            'purchase_date' => null,
        ]);

        $this->assertNull($asset->currentBookValue());
        $this->assertNull($asset->depreciationPercent());
    }
}
