<?php

namespace Tests\Feature;

use App\Filament\Resources\Journals\Pages\CreateJournal;
use App\Filament\Resources\Journals\Pages\EditJournal;
use App\Filament\Resources\Journals\Pages\ListJournals;
use App\Filament\Resources\PortalLinks\Pages\CreatePortalLink;
use App\Filament\Resources\SiteSettings\Pages\EditSiteSetting;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\TeamMembers\Pages\EditTeamMember;
use App\Models\Category;
use App\Models\Journal;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortalBackofficeTest extends TestCase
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

    public function test_public_page_displays_saved_content_and_only_published_journals(): void
    {
        SiteSetting::findOrFail(1)->update(['hero_title' => 'Portal Riset Terbaru']);
        Journal::where('code', 'IJOLIDA')->update(['is_published' => false]);
        Journal::where('code', 'JHPSM')->update(['ojs_url' => 'https://example.org/ojs']);
        $this->get('/')->assertOk()->assertSee('Portal Riset Terbaru')->assertSee('https://example.org/ojs')->assertDontSee('International Journal of Linguistics and Discourse Analytics');
    }

    public function test_admin_pages_require_authentication_and_admin_privileges(): void
    {
        $this->get('/admin/journals')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/journals')->assertForbidden();
    }

    public function test_administrator_can_open_all_management_pages(): void
    {
        $this->actingAs($this->administrator());
        $journal = Journal::where('code', 'IJOLIDA')->firstOrFail();

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Lihat Portal Publik')
            ->assertSee('href="'.route('home').'"', false)
            ->assertDontSee('<span class="fi-sidebar-item-label">Lihat Portal Publik</span>', false);

        foreach ([
            '/journals',
            '/journals/create',
            "/journals/{$journal->id}/edit",
            '/categories',
            '/categories/create',
            '/team-members',
            '/team-members/create',
            '/site-settings',
            '/portal-links',
            '/portal-links/create',
        ] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_administrator_can_create_journal_and_it_appears_on_public_page(): void
    {
        $this->actingAs($this->administrator());
        Livewire::test(CreateJournal::class)
            ->fillForm([
                'title' => 'Jurnal Riset Baru',
                'code' => 'JRB',
                'description' => 'Deskripsi penelitian baru.',
                'journal_url' => 'https://example.org/jrb-info',
                'ojs_url' => 'https://example.org/jrb',
                'submission_url' => 'https://example.org/jrb-submit',
                'sort_order' => 20,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('journals', [
            'code' => 'JRB',
            'title' => 'Jurnal Riset Baru',
            'journal_url' => 'https://example.org/jrb-info',
            'ojs_url' => 'https://example.org/jrb',
            'submission_url' => 'https://example.org/jrb-submit',
        ]);
        $this->get('/')
            ->assertSee('Jurnal Riset Baru')
            ->assertSee('https://example.org/jrb-info')
            ->assertSee('https://example.org/jrb')
            ->assertSee('https://example.org/jrb-submit')
            ->assertSee('>Link Jurnal</a>', false)
            ->assertSee('>Current Jurnal</a>', false)
            ->assertSee('>Submit Jurnal</a>', false);
    }

    public function test_administrator_can_create_reputable_journals_with_indexing_links(): void
    {
        $this->actingAs($this->administrator());
        $category = Category::where('name', 'Tourism & Hospitality')->firstOrFail();
        Livewire::test(CreateJournal::class)
            ->fillForm([
                'title' => 'Jurnal Pariwisata Bereputasi',
                'code' => 'JPB',
                'category_id' => $category->id,
                'issn' => '1234-5678',
                'is_reputable' => true,
                'publisher' => 'Denpasar Institute Press',
                'official_email' => 'journal@example.org',
                'indexing_links' => [
                    ['label' => 'Scopus', 'url' => 'https://scopus.example.org/journal'],
                    ['label' => 'Copernicus', 'url' => 'https://copernicus.example.org/journal'],
                    ['label' => 'Others', 'url' => 'https://others.example.org/journal'],
                ],
                'journal_url' => 'https://example.org/journal-info',
                'description' => 'Publikasi penelitian pariwisata.',
                'ojs_url' => 'https://example.org/current',
                'sort_order' => 20,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('journals', ['code' => 'JPB', 'is_reputable' => true, 'publisher' => 'Denpasar Institute Press', 'official_email' => 'journal@example.org']);
        $this->get('/reputable-journals')
            ->assertSee('Jurnal Pariwisata Bereputasi')
            ->assertSee('JPB')
            ->assertSee('1234-5678')
            ->assertSee('Scopus')
            ->assertSee('Copernicus')
            ->assertSee('Others')
            ->assertSee('data-indexers="scopus copernicus others"', false)
            ->assertSee('data-reputable-filter="copernicus"', false)
            ->assertSee('data-reputable-filter="others"', false)
            ->assertSee('class="journal-card"', false)
            ->assertDontSee('class="reputable-card"', false)
            ->assertSee('reputable-search');
        $this->get('/')
            ->assertSee('IT &amp; Computer Science', false)
            ->assertSee('Natural Science &amp; Environment', false)
            ->assertSee('Tourism &amp; Hospitality', false)
            ->assertSee('Interdisciplinary')
            ->assertSee('Culture &amp; Anthropology', false)
            ->assertSee('data-catalog-indexer="all"', false)
            ->assertSee('data-catalog-indexer="sinta"', false)
            ->assertDontSee('class="reputable-page"', false)
            ->assertDontSee('id="reputable-dialog"', false);
    }

    public function test_administrator_can_add_edit_and_delete_custom_indexing_links(): void
    {
        $this->actingAs($this->administrator());
        $journal = Journal::where('code', 'IJOLIDA')->firstOrFail();

        Livewire::test(EditJournal::class, ['record' => $journal->getRouteKey()])
            ->fillForm([
                'indexing_links' => [
                    ['label' => 'Garuda', 'url' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18123'],
                    ['label' => 'Google Scholar', 'url' => 'https://scholar.google.com/citations?user=updated'],
                    ['label' => 'DOAJ', 'url' => 'https://doaj.org/toc/2721-8880'],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $journal->refresh();
        $this->assertSame([
            'garuda' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18123',
            'Google Scholar' => 'https://scholar.google.com/citations?user=updated',
            'DOAJ' => 'https://doaj.org/toc/2721-8880',
        ], $journal->indexing_links);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://scholar.google.com/citations?user=updated', false)
            ->assertSee('https://doaj.org/toc/2721-8880', false)
            ->assertSee('data-indexers="garuda google-scholar doaj"', false)
            ->assertSee('data-catalog-indexer="google-scholar"', false)
            ->assertSee('data-catalog-indexer="doaj"', false);

        Livewire::test(EditJournal::class, ['record' => $journal->getRouteKey()])
            ->fillForm([
                'indexing_links' => [
                    ['label' => 'Garuda', 'url' => 'https://garuda.example.org/a'],
                    ['label' => 'garuda', 'url' => 'https://garuda.example.org/b'],
                ],
            ])
            ->call('save')
            ->assertHasFormErrors(['indexing_links']);

        Livewire::test(EditJournal::class, ['record' => $journal->getRouteKey()])
            ->fillForm([
                'indexing_links' => [
                    ['label' => 'Web of Science', 'url' => 'https://mjl.clarivate.com/a'],
                    ['label' => 'wos', 'url' => 'https://mjl.clarivate.com/b'],
                ],
            ])
            ->call('save')
            ->assertHasFormErrors(['indexing_links']);

        Livewire::test(EditJournal::class, ['record' => $journal->getRouteKey()])
            ->fillForm([
                'indexing_links' => [
                    ['label' => 'DOAJ', 'url' => 'javascript:alert(1)'],
                ],
            ])
            ->call('save')
            ->assertHasFormErrors();
    }

    public function test_administrator_can_update_team_member_academic_links(): void
    {
        $this->actingAs($this->administrator());
        $member = TeamMember::firstOrFail();

        Livewire::test(EditTeamMember::class, ['record' => $member->getRouteKey()])
            ->fillForm([
                'sinta_url' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/123456',
                'scopus_url' => 'https://www.scopus.com/authid/detail.uri?authorId=987654',
                'orcid_url' => 'https://orcid.org/0000-0002-1825-0097',
                'google_scholar_url' => 'https://scholar.google.com/citations?user=xyz123',
                'others_url' => 'https://example.org/profile/editor',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('team_members', [
            'id' => $member->id,
            'sinta_url' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/123456',
            'scopus_url' => 'https://www.scopus.com/authid/detail.uri?authorId=987654',
            'orcid_url' => 'https://orcid.org/0000-0002-1825-0097',
            'google_scholar_url' => 'https://scholar.google.com/citations?user=xyz123',
            'others_url' => 'https://example.org/profile/editor',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://sinta.kemdiktisaintek.go.id/authors/profile/123456', false)
            ->assertSee('https://www.scopus.com/authid/detail.uri?authorId=987654', false)
            ->assertSee('https://orcid.org/0000-0002-1825-0097', false)
            ->assertSee('https://scholar.google.com/citations?user=xyz123', false)
            ->assertSee('https://example.org/profile/editor', false)
            ->assertSee('>ORCID</a>', false)
            ->assertSee('>Google Scholar</a>', false)
            ->assertSee('>Others</a>', false);
    }

    public function test_unsafe_ojs_and_navigation_urls_are_rejected(): void
    {
        $this->actingAs($this->administrator());
        Livewire::test(CreateJournal::class)
            ->fillForm([
                'title' => 'Tidak Valid',
                'code' => 'BAD',
                'description' => 'Contoh.',
                'journal_url' => 'javascript:alert(1)',
                'ojs_url' => 'javascript:alert(1)',
                'sort_order' => 0,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['journal_url', 'ojs_url']);
        Livewire::test(CreatePortalLink::class)
            ->fillForm([
                'label' => 'Tidak valid',
                'url' => 'javascript:alert(1)',
                'placement' => 'header',
                'sort_order' => 0,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['url']);
        $this->assertDatabaseMissing('journals', ['code' => 'BAD']);
    }

    public function test_administrator_can_edit_and_delete_journals(): void
    {
        $this->actingAs($this->administrator());
        $journal = Journal::where('code', 'IJOLIDA')->firstOrFail();
        Livewire::test(EditJournal::class, ['record' => $journal->getRouteKey()])
            ->fillForm(['title' => 'Judul Diperbarui', 'is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('journals', ['id' => $journal->id, 'title' => 'Judul Diperbarui', 'is_published' => false]);
        $this->get('/')->assertDontSee('Judul Diperbarui');
        Livewire::test(ListJournals::class)->callAction(TestAction::make('delete')->table($journal))->assertHasNoActionErrors();
        $this->assertDatabaseMissing('journals', ['id' => $journal->id]);
    }

    public function test_settings_can_be_edited_but_not_created_or_deleted(): void
    {
        $this->actingAs($this->administrator());
        $settings = SiteSetting::findOrFail(1);
        $this->get('/admin/site-settings')
            ->assertOk()
            ->assertSee('Teks &amp; Slider Banner Utama (Hero)', false)
            ->assertSee('Gambar slider hero')
            ->assertSee('Acak Katalog Jurnal');
        Livewire::test(EditSiteSetting::class)
            ->fillForm(['hero_title' => 'Judul dari Backoffice'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->get('/')->assertSee('Judul dari Backoffice');
        $this->assertFalse(SiteSettingResource::canCreate());
        $this->assertFalse(SiteSettingResource::canDelete($settings));
    }

    public function test_administrator_can_configure_catalog_shuffle_settings_from_backoffice(): void
    {
        $this->actingAs($this->administrator());
        $settings = SiteSetting::findOrFail(1);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm([
                'journal_shuffle_on_load' => false,
                'journal_auto_shuffle' => true,
                'journal_shuffle_interval_seconds' => 12,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'journal_shuffle_on_load' => false,
            'journal_auto_shuffle' => true,
            'journal_shuffle_interval_seconds' => 12,
        ]);

        $expectedOrderedIds = Journal::query()
            ->where('is_published', true)
            ->where('is_reputable', false)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $homeResponse = $this->get('/')
            ->assertOk()
            ->assertSee('data-auto-shuffle="true"', false)
            ->assertSee('data-shuffle-interval="12000"', false);

        $this->assertSame($expectedOrderedIds, $homeResponse->viewData('journals')->pluck('id')->all());

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm([
                'journal_auto_shuffle' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('data-auto-shuffle="false"', false);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm([
                'journal_auto_shuffle' => true,
                'journal_shuffle_interval_seconds' => 1,
            ])
            ->call('save')
            ->assertHasFormErrors(['journal_shuffle_interval_seconds']);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm([
                'journal_auto_shuffle' => true,
                'journal_shuffle_interval_seconds' => 121,
            ])
            ->call('save')
            ->assertHasFormErrors(['journal_shuffle_interval_seconds']);
    }

    public function test_administrator_can_upload_hero_slider_images_and_render_them_on_home_page(): void
    {
        Storage::fake('public');
        $this->actingAs($this->administrator());
        $settings = SiteSetting::findOrFail(1);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm([
                'hero_slides' => [
                    UploadedFile::fake()->image('slide-1.jpg', 1200, 600),
                    UploadedFile::fake()->image('slide-2.png', 1200, 600),
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $settings->refresh();
        $this->assertCount(2, $settings->hero_slides);

        foreach ($settings->hero_slides as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee("data-background-images='".json_encode($settings->heroBackgroundUrls(), JSON_UNESCAPED_SLASHES)."'", false)
            ->assertDontSee('images/academic-banner.jpg', false);
    }

    public function test_seed_is_repeatable_without_duplicate_content(): void
    {
        $this->seed(PortalSeeder::class);
        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseCount('journals', 12);
        $this->assertDatabaseCount('team_members', 17);
    }
}
