<?php

namespace Tests\Feature;

use App\Models\Journal;
use App\Models\SiteSetting;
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

    public function test_home_page_displays_catalog_journals_in_sort_order_by_default_and_randomizes_when_enabled(): void
    {
        $this->seed(PortalSeeder::class);

        $settings = SiteSetting::findOrFail(1);
        $this->assertFalse($settings->journal_shuffle_on_load);
        $this->assertFalse($settings->journal_auto_shuffle);

        $orderedIds = Journal::query()
            ->where('is_published', true)
            ->where('is_reputable', false)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $defaultResponse = $this->get('/')
            ->assertOk()
            ->assertSee('data-auto-shuffle="false"', false);

        $this->assertSame($orderedIds, $defaultResponse->viewData('journals')->pluck('id')->all());

        $settings->update(['journal_shuffle_on_load' => true]);

        $expectedIds = collect($orderedIds)->sort()->values()->all();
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
