<?php

namespace Tests\Feature;

use App\Models\Journal;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReputableJournalFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalSeeder::class);
    }

    public function test_home_page_renders_reputable_journal_modal_form(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('id="open-reputable-form"', false)
            ->assertSee('id="reputable-dialog"', false)
            ->assertSee('Nama Jurnal')
            ->assertSee('Singkatan Jurnal')
            ->assertSee('E-ISSN')
            ->assertSee('Penerbit')
            ->assertSee('Email Resmi')
            ->assertSee('Link Pengindex')
            ->assertSee('Link Jurnal (Button Selengkapnya)')
            ->assertSee('Link Current Jurnal (Button Kunjungi)')
            ->assertSee('Unggah Cover Jurnal')
            ->assertSee('Deskripsi Jurnal');
    }

    public function test_public_visitor_can_submit_reputable_journal_pending_admin_review(): void
    {
        Storage::fake('public');

        $response = $this->post(route('reputable-journals.store'), [
            'title' => 'International Journal of Sustainable Tourism',
            'code' => 'IJST',
            'issn' => '2988-1234',
            'publisher' => 'Denpasar Institute Press',
            'official_email' => 'ijst@denpasarinstitute.com',
            'indexing_links' => [
                'scopus' => 'https://www.scopus.com/sourceid/12345',
                'sinta' => 'https://sinta.kemdikbud.go.id/journals/profile/123',
                'wos' => '',
                'google_scholar' => 'https://scholar.google.com/citations?user=abc',
                'garuda' => 'https://garuda.kemdikbud.go.id/journal/view/456',
            ],
            'journal_url' => 'https://ejurnal.denpasarinstitute.com/ijst',
            'ojs_url' => 'https://ejurnal.denpasarinstitute.com/ijst/issue/current',
            'cover' => UploadedFile::fake()->image('cover-ijst.jpg', 400, 600),
            'description' => 'Jurnal bereputasi internasional di bidang pariwisata berkelanjutan.',
        ]);

        $response->assertRedirect(route('home').'#reputable-journal')
            ->assertSessionHas('reputable_success');

        $journal = Journal::where('code', 'IJST')->firstOrFail();

        $this->assertTrue($journal->is_reputable);
        $this->assertFalse($journal->is_published);
        $this->assertNull($journal->category_id);
        $this->assertSame('International Journal of Sustainable Tourism', $journal->title);
        $this->assertSame('2988-1234', $journal->issn);
        $this->assertSame('Denpasar Institute Press', $journal->publisher);
        $this->assertSame('ijst@denpasarinstitute.com', $journal->official_email);
        $this->assertSame([
            'scopus' => 'https://www.scopus.com/sourceid/12345',
            'sinta' => 'https://sinta.kemdikbud.go.id/journals/profile/123',
            'google_scholar' => 'https://scholar.google.com/citations?user=abc',
            'garuda' => 'https://garuda.kemdikbud.go.id/journal/view/456',
        ], $journal->indexing_links);
        Storage::disk('public')->assertExists($journal->cover);

        // Pending review: must not appear publicly until admin publishes it
        $this->get('/')->assertDontSee('International Journal of Sustainable Tourism');

        $journal->update(['is_published' => true]);
        $this->get('/')->assertSee('International Journal of Sustainable Tourism');
    }

    public function test_reputable_journal_form_validates_required_unique_and_url_fields(): void
    {
        $response = $this->from(route('home'))->post(route('reputable-journals.store'), [
            'code' => 'JSET', // already seeded
            'official_email' => 'bukan-email',
            'journal_url' => 'javascript:alert(1)',
            'ojs_url' => 'ftp://example.org',
            'indexing_links' => [
                'scopus' => 'not-a-url',
            ],
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrorsIn('reputableJournal', [
                'title',
                'code',
                'official_email',
                'journal_url',
                'ojs_url',
                'indexing_links.scopus',
                'description',
            ]);
    }
}
