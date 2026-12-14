<?php

namespace Tests\Feature;

use App\Models\Journal;
use App\Models\JournalManagerApplication;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JournalManagerApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortalSeeder::class);
    }

    public function test_home_page_renders_manager_modal_with_dynamic_published_journals(): void
    {
        Journal::where('code', 'IJAS')->update(['is_published' => false]);
        Journal::where('code', 'JSEA')->update(['title' => 'Jurnal Sains Ekonomi dan Akuntansi (JSEA)']);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('id="open-manager-form"', false)
            ->assertSee('id="manager-dialog"', false)
            ->assertSee('Form Pendaftaran Sebagai Manajer, Editor, dan/atau Reviewer')
            ->assertSee('id="empty-reset-catalog"', false)
            ->assertSee('Daftar sebagai Pengelola')
            ->assertDontSee('PORTAL AKADEMIK')
            ->assertDontSee('KATALOG PUBLIKASI')
            ->assertDontSee('JURNAL MANAJEMEN')
            ->assertDontSee('PROFIL JURNAL')
            ->assertSee('Nama Lengkap dengan Gelar')
            ->assertSee('HP/ Whatsapp')
            ->assertSee('Jurnal SDM dan Ekonomi Terapan (JSET)')
            ->assertSee('Jurnal Sains Ekonomi dan Akuntansi (JSEA)')
            ->assertDontSee('Jurnal Sains Ekonomi dan Akuntansi (JSEA) (JSEA)')
            ->assertSee('Jurnal Neraca Keadilan (JUNEK)')
            ->assertSee(JournalManagerApplication::PROFILE_EXAMPLE_URL, false)
            ->assertSee(JournalManagerApplication::STATEMENT_TEMPLATE_URL)
            ->assertDontSee('International Journal of Art and Socio-Cultural Studies (IJAS)');
    }

    public function test_public_visitor_can_submit_journal_manager_application_with_files(): void
    {
        Storage::fake('local');

        $jset = Journal::where('code', 'JSET')->firstOrFail();
        $jptp = Journal::where('code', 'JPTP')->firstOrFail();

        $response = $this->post(route('manager-applications.store'), [
            'full_name' => 'Dr. Ni Luh Sari, M.Pd.',
            'whatsapp' => '081234567890',
            'affiliation' => 'Universitas Udayana',
            'email' => 'sari@example.ac.id',
            'address' => 'Jl. Sudirman No. 10, Denpasar',
            'field_of_study' => 'Pendidikan dan Ekonomi',
            'has_editorial_experience' => '1',
            'roles' => ['Editor', 'Reviewer'],
            'journals' => [$jset->id, $jptp->id],
            'short_profile' => 'Dosen dan peneliti bidang pendidikan ekonomi.',
            'photo' => UploadedFile::fake()->image('foto-setengah-badan.jpg', 400, 500),
            'orcid_id' => '0000-0002-1825-0097',
            'sinta_id' => '6012345',
            'scopus_id' => '57201234567',
            'google_scholar_id' => 'AbCdEfG123',
            'willing_to_be_listed' => '1',
            'statement_letter' => UploadedFile::fake()->create('surat-pernyataan.pdf', 250, 'application/pdf'),
            'cv' => UploadedFile::fake()->create('cv-sari.pdf', 400, 'application/pdf'),
        ]);

        $response->assertRedirect(route('home').'#pengelola')
            ->assertSessionHas('manager_success');

        $application = JournalManagerApplication::firstOrFail();
        $this->assertSame('Dr. Ni Luh Sari, M.Pd.', $application->full_name);
        $this->assertSame('081234567890', $application->whatsapp);
        $this->assertTrue($application->has_editorial_experience);
        $this->assertTrue($application->willing_to_be_listed);
        $this->assertSame(['Editor', 'Reviewer'], $application->roles);
        $this->assertSame([
            "{$jset->title} ({$jset->code})",
            "{$jptp->title} ({$jptp->code})",
        ], $application->journals);

        Storage::disk('local')->assertExists($application->photo_path);
        Storage::disk('local')->assertExists($application->statement_letter_path);
        Storage::disk('local')->assertExists($application->cv_path);
    }

    public function test_manager_application_validates_required_and_domain_fields(): void
    {
        $unpublishedJournal = Journal::where('code', 'IJAS')->firstOrFail();
        $unpublishedJournal->update(['is_published' => false]);

        $response = $this->from(route('home'))->post(route('manager-applications.store'), [
            'roles' => ['Peran Tidak Sah'],
            'journals' => [$unpublishedJournal->id],
        ]);

        $response->assertRedirect(route('home'))
            ->assertSessionHasErrorsIn('managerApplication', [
                'full_name',
                'whatsapp',
                'willing_to_be_listed',
                'roles.0',
                'journals.0',
            ]);

        $this->assertDatabaseCount('journal_manager_applications', 0);
    }

    public function test_admin_can_view_submitted_applications_in_backoffice(): void
    {
        JournalManagerApplication::create([
            'full_name' => 'Prof. I Made Putra',
            'whatsapp' => '081999888777',
            'affiliation' => 'Politeknik Negeri Bali',
            'roles' => ['Editor-in-Chief'],
            'journals' => ['Jurnal Sains Pariwisata dan Perhotelan (JSPP)'],
            'willing_to_be_listed' => true,
        ]);

        $this->get('/admin/journal-manager-applications')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())
            ->get('/admin/journal-manager-applications')
            ->assertForbidden();

        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)
            ->get('/admin/journal-manager-applications')
            ->assertOk()
            ->assertSee('Prof. I Made Putra')
            ->assertSee('081999888777');
    }
}
