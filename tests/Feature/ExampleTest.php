<?php

namespace Tests\Feature;

use App\Models\Journal;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(PortalSeeder::class);
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_home_page_displays_catalog_journals_in_random_order(): void
    {
        $this->seed(PortalSeeder::class);

        $expectedIds = Journal::query()
            ->where('is_published', true)
            ->where('is_reputable', false)
            ->pluck('id')
            ->sort()
            ->values()
            ->all();

        $orders = [];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->get('/');
            $response->assertOk();

            $renderedIds = $response->viewData('journals')->pluck('id')->all();
            $sortedRenderedIds = $renderedIds;
            sort($sortedRenderedIds);

            $this->assertSame($expectedIds, $sortedRenderedIds);
            $orders[] = $renderedIds;
        }

        $uniqueOrders = collect($orders)->map(fn (array $ids): string => implode(',', $ids))->unique();
        $this->assertGreaterThan(1, $uniqueOrders->count());
    }
}
