<?php

namespace Tests\Feature;

use App\Filament\Resources\Journals\Pages\ManageJournals;
use App\Filament\Resources\PortalLinks\Pages\ManagePortalLinks;
use App\Filament\Resources\SiteSettings\Pages\ManageSiteSettings;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Models\Category;
use App\Models\Journal;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        foreach (['', '/journals', '/categories', '/team-members', '/site-settings', '/portal-links'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_administrator_can_create_journal_and_it_appears_on_public_page(): void
    {
        $this->actingAs($this->administrator());
        Livewire::test(ManageJournals::class)->callAction(CreateAction::class, data: [
            'title' => 'Jurnal Riset Baru', 'code' => 'JRB', 'description' => 'Deskripsi penelitian baru.',
            'ojs_url' => 'https://example.org/jrb', 'sort_order' => 20, 'is_published' => true,
        ])->assertHasNoActionErrors();
        $this->assertDatabaseHas('journals', ['code' => 'JRB', 'title' => 'Jurnal Riset Baru']);
        $this->get('/')->assertSee('Jurnal Riset Baru')->assertSee('https://example.org/jrb');
    }

    public function test_administrator_can_create_reputable_journals_with_indexing_links(): void
    {
        $this->actingAs($this->administrator());
        $category = Category::where('name', 'Pariwisata')->firstOrFail();
        Livewire::test(ManageJournals::class)->callAction(CreateAction::class, data: [
            'title' => 'Jurnal Pariwisata Bereputasi',
            'code' => 'JPB',
            'category_id' => $category->id,
            'issn' => '1234-5678',
            'publisher' => 'Denpasar Institute Press',
            'official_email' => 'journal@example.org',
            'indexing_links' => ['scopus' => 'https://scopus.example.org/journal'],
            'journal_url' => 'https://example.org/journal-info',
            'description' => 'Publikasi penelitian pariwisata.',
            'ojs_url' => 'https://example.org/current',
            'is_reputable' => true,
            'sort_order' => 20,
            'is_published' => true,
        ])->assertHasNoActionErrors();
        $this->assertDatabaseHas('journals', ['code' => 'JPB', 'is_reputable' => true, 'publisher' => 'Denpasar Institute Press']);
        $this->get('/reputable-journals')->assertSee('Jurnal Pariwisata Bereputasi')->assertSee('Scopus')->assertSee('journal@example.org')->assertSee('reputable-search');
        $this->get('/')->assertDontSee('class="reputable-page"');
    }

    public function test_unsafe_ojs_and_navigation_urls_are_rejected(): void
    {
        $this->actingAs($this->administrator());
        Livewire::test(ManageJournals::class)->callAction(CreateAction::class, data: [
            'title' => 'Tidak Valid', 'code' => 'BAD', 'description' => 'Contoh.',
            'ojs_url' => 'javascript:alert(1)', 'sort_order' => 0, 'is_published' => true,
        ])->assertHasActionErrors(['ojs_url']);
        Livewire::test(ManagePortalLinks::class)->callAction(CreateAction::class, data: [
            'label' => 'Tidak valid', 'url' => 'javascript:alert(1)', 'placement' => 'header', 'sort_order' => 0, 'is_published' => true,
        ])->assertHasActionErrors(['url']);
        $this->assertDatabaseMissing('journals', ['code' => 'BAD']);
    }

    public function test_administrator_can_edit_and_delete_journals(): void
    {
        $this->actingAs($this->administrator());
        $journal = Journal::where('code', 'IJOLIDA')->firstOrFail();
        Livewire::test(ManageJournals::class)->callAction(TestAction::make('edit')->table($journal), data: [
            'title' => 'Judul Diperbarui', 'is_published' => false,
        ])->assertHasNoActionErrors();
        $this->assertDatabaseHas('journals', ['id' => $journal->id, 'title' => 'Judul Diperbarui', 'is_published' => false]);
        $this->get('/')->assertDontSee('Judul Diperbarui');
        Livewire::test(ManageJournals::class)->callAction(TestAction::make('delete')->table($journal))->assertHasNoActionErrors();
        $this->assertDatabaseMissing('journals', ['id' => $journal->id]);
    }

    public function test_settings_can_be_edited_but_not_created_or_deleted(): void
    {
        $this->actingAs($this->administrator());
        $settings = SiteSetting::findOrFail(1);
        Livewire::test(ManageSiteSettings::class)
            ->callAction(TestAction::make('edit')->table($settings), data: ['hero_title' => 'Judul dari Backoffice'])
            ->assertHasNoActionErrors();
        $this->get('/')->assertSee('Judul dari Backoffice');
        $this->assertFalse(SiteSettingResource::canCreate());
        $this->assertFalse(SiteSettingResource::canDelete($settings));
    }

    public function test_seed_is_repeatable_without_duplicate_content(): void
    {
        $this->seed(PortalSeeder::class);
        $this->assertDatabaseCount('site_settings', 1);
        $this->assertDatabaseCount('journals', 12);
        $this->assertDatabaseCount('team_members', 17);
    }
}
