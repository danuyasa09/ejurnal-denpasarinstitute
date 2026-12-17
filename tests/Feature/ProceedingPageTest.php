<?php

namespace Tests\Feature;

use App\Filament\Resources\Proceedings\Pages\CreateProceeding;
use App\Filament\Resources\Proceedings\Pages\EditProceeding;
use App\Filament\Resources\Proceedings\Pages\ListProceedings;
use App\Models\Category;
use App\Models\PortalLink;
use App\Models\Proceeding;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProceedingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalSeeder::class);
    }

    private function administrator(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_proceedings_page_renders_catalog_filters_and_proceeding_journal_buttons(): void
    {
        $proceedingsUrl = route('proceedings.index');
        $homeUrl = route('home');

        $this->get($homeUrl)
            ->assertOk()
            ->assertSee('<a href="'.$proceedingsUrl.'" class="">Prosiding</a>', false);

        Proceeding::where('code', 'SNRI')->update(['is_published' => false]);

        $this->get($proceedingsUrl)
            ->assertOk()
            ->assertSee('<a href="'.$proceedingsUrl.'" class="active">Prosiding</a>', false)
            ->assertSee('<a href="'.$homeUrl.'" class="">Beranda</a>', false)
            ->assertSee('id="proceeding-search"', false)
            ->assertSee('data-proceeding-category="Semua Bidang"', false)
            ->assertSee('data-proceeding-indexer="all"', false)
            ->assertSee('id="reset-proceeding-filters"', false)
            ->assertSee('International Conference on Science and Technology')
            ->assertSee('International Conference on Tourism and Hospitality')
            ->assertDontSee('Seminar Nasional Riset &amp; Inovasi Berkelanjutan', false)
            ->assertSee('e-ISBN: 978-623-8011-01-4')
            ->assertSee('<strong>Publisher:</strong> Denpasar Institute Press', false)
            ->assertSee('class="proceeding-details"', false)
            ->assertSee('data-proceeding-toggle', false)
            ->assertSee('https://ejournal.denpasarinstitute.com/index.php/ICST/issue/current', false)
            ->assertSee('>Prosiding Jurnal</a>', false)
            ->assertSee('>Selengkapnya</button>', false);
    }

    public function test_navigation_resolves_legacy_croshiding_label_to_proceedings_page(): void
    {
        PortalLink::where('placement', 'header')
            ->where('label', 'Prosiding')
            ->update(['label' => 'Croshiding', 'url' => '#kontak']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<a href="'.route('proceedings.index').'" class="">Croshiding</a>', false);
    }

    public function test_administrator_can_manage_proceedings_and_custom_indexing_links(): void
    {
        $this->actingAs($this->administrator());
        $category = Category::where('name', 'IT & Computer Science')->firstOrFail();

        $this->get('/admin/proceedings')->assertOk();
        $this->get('/admin/proceedings/create')->assertOk();

        Livewire::test(CreateProceeding::class)
            ->fillForm([
                'title' => 'Prosiding Seminar Kecerdasan Buatan',
                'code' => 'PSKB-2026',
                'category_id' => $category->id,
                'isbn_issn' => '978-623-8011-99-1',
                'organizer' => 'Denpasar Institute',
                'event_date' => '20 November 2026',
                'location' => 'Denpasar, Bali',
                'publisher' => 'Denpasar Institute Press',
                'indexing_links' => [
                    ['label' => 'Garuda', 'url' => 'https://garuda.example.org/pskb'],
                    ['label' => 'DOAJ', 'url' => 'https://doaj.org/toc/pskb'],
                ],
                'detail_url' => 'https://example.org/pskb-info',
                'proceeding_url' => 'https://example.org/pskb-prosiding',
                'description' => 'Kumpulan artikel seminar kecerdasan buatan.',
                'sort_order' => 10,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $proceeding = Proceeding::where('code', 'PSKB-2026')->firstOrFail();

        $this->assertSame([
            'garuda' => 'https://garuda.example.org/pskb',
            'DOAJ' => 'https://doaj.org/toc/pskb',
        ], $proceeding->indexing_links);

        $this->get(route('proceedings.index'))
            ->assertOk()
            ->assertSee('Prosiding Seminar Kecerdasan Buatan')
            ->assertSee('https://example.org/pskb-prosiding', false)
            ->assertSee('data-indexers="garuda doaj"', false)
            ->assertSee('data-proceeding-indexer="doaj"', false);

        Livewire::test(EditProceeding::class, ['record' => $proceeding->getRouteKey()])
            ->fillForm([
                'title' => 'Prosiding AI Diperbarui',
                'proceeding_url' => 'https://example.org/pskb-updated',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('proceedings', [
            'id' => $proceeding->id,
            'title' => 'Prosiding AI Diperbarui',
            'proceeding_url' => 'https://example.org/pskb-updated',
        ]);

        Livewire::test(EditProceeding::class, ['record' => $proceeding->getRouteKey()])
            ->fillForm([
                'detail_url' => 'javascript:alert(1)',
                'proceeding_url' => 'javascript:alert(2)',
            ])
            ->call('save')
            ->assertHasFormErrors(['detail_url', 'proceeding_url']);

        Livewire::test(ListProceedings::class)
            ->callAction(TestAction::make('delete')->table($proceeding))
            ->assertHasNoActionErrors();

        $this->assertDatabaseMissing('proceedings', ['id' => $proceeding->id]);
    }
}
