<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Journal;
use App\Models\Partner;
use App\Models\PortalLink;
use App\Models\Proceeding;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::firstOrCreate(['id' => 1], [
            'site_name' => 'Denpasar Institute', 'tagline' => 'Research & Innovation',
            'hero_title' => 'E-Journal Denpasar Institute',
            'hero_subtitle' => 'Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute',
            'hero_note' => 'Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.',
            'email' => 'ejournal@denpasarinstitute.com', 'location' => 'Denpasar, Bali Indonesia',
            'footer_description' => 'Portal Jurnal Ilmiah resmi dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute',
            'footer_note' => 'Dikelola secara profesional untuk memajukan publikasi penelitian dan diseminasi ilmu pengetahuan.',
        ])->update(['email' => 'ejournal@denpasarinstitute.com']);
        $categoryNames = [
            'IT & Computer Science',
            'Natural Science & Environment',
            'Tourism & Hospitality',
            'Culture & Anthropology',
            'Interdisciplinary',
        ];
        $categories = collect($categoryNames)
            ->mapWithKeys(fn (string $name, int $index): array => [$name => Category::updateOrCreate(['name' => $name], ['sort_order' => $index])->id]);
        foreach ([
            ['JSET', 'Jurnal SDM dan Ekonomi Terapan', 'Interdisciplinary', '2999-0004', 'jset@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/JSET', 'https://ejournal.denpasarinstitute.com/index.php/JSET/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JPTP', 'Jurnal Pendidikan dan Teknologi Pembelajaran', 'Interdisciplinary', '2999-0005', 'jptp@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/jptp', 'https://ejournal.denpasarinstitute.com/index.php/jptp/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JSEA', 'Jurnal Sains Ekonomi dan Akuntansi', 'Interdisciplinary', '2999-0002', 'latifabagroup@gmail.com', 'https://ejournal.denpasarinstitute.com/index.php/jsea', 'https://ejournal.denpasarinstitute.com/index.php/jsea/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JSPP', 'Jurnal Sains Pariwisata dan Perhotelan', 'Tourism & Hospitality', '3032-7938', 'jspp@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/jspp', 'https://ejournal.denpasarinstitute.com/index.php/jspp/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JUNEK', 'Jurnal Neraca Keadilan', 'Interdisciplinary', '2999-0007', 'jnk@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/JNK', 'https://ejournal.denpasarinstitute.com/index.php/JNK/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JASINTEK', 'Jurnal Aplikasi dan Inovasi IPTEK', 'IT & Computer Science', '2721-1061', 'jasintek@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/JASINTEK', 'https://ejournal.denpasarinstitute.com/index.php/JASINTEK/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18105', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/journals/profile/9448', 'others' => 'https://scholar.google.com/citations?user=f0i654oAAAAJ&hl=en']],
            ['JSDKA', 'Jurnal Sains Data dan Kecerdasan Artifisial', 'IT & Computer Science', '2999-0008', 'jsdka@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/jsdka', 'https://ejournal.denpasarinstitute.com/index.php/jsdka/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JKTSA', 'Journal of Komputasi Terapan dan Sistem Aplikasi', 'IT & Computer Science', '2999-0006', 'jksta@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/JKSTA', 'https://ejournal.denpasarinstitute.com/index.php/JKSTA/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JHPSM', 'Journal of Health Promotion and Service Management', 'Natural Science & Environment', '2999-0003', 'jhpsm@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/JHPSM', 'https://ejournal.denpasarinstitute.com/index.php/JHPSM/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['JCDDC', 'Journal of Creative Design and Digital Communication', 'Interdisciplinary', '2999-0009', 'jcddc@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/jcddc', 'https://ejournal.denpasarinstitute.com/index.php/jcddc/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['IJOLIDA', 'International Journal of Linguistics and Discourse Analytics', 'Culture & Anthropology', '2721-8880', 'ijolida@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/IJOLIDA', 'https://ejournal.denpasarinstitute.com/index.php/IJOLIDA/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/journal/view/18123', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/journals/profile/8830', 'others' => 'https://scholar.google.com/citations?user=aXYg8vkAAAAJ&hl=en']],
            ['IJAS', 'International Journal of Art and Socio-Cultural Studies', 'Culture & Anthropology', '2999-0001', 'ijas@denpasarinstitute.com', 'https://ejournal.denpasarinstitute.com/index.php/IJAS', 'https://ejournal.denpasarinstitute.com/index.php/IJAS/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/', 'others' => 'https://scholar.google.com/citations?user=NG5yIq0AAAAJ&hl=id']],
        ] as $index => [$code, $title, $category, $issn, $officialEmail, $journalUrl, $ojsUrl, $indexingLinks]) {
            Journal::firstOrCreate(['code' => $code], [
                'title' => $title,
                'category_id' => $categories[$category],
                'description' => $title.' merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.',
                'issn' => $issn,
                'publisher' => 'Denpasar Institute',
                'official_email' => $officialEmail,
                'journal_url' => $journalUrl,
                'ojs_url' => $ojsUrl,
                'indexing_links' => $indexingLinks,
                'sort_order' => $index,
            ]);
        }
        Category::whereNotIn('name', $categoryNames)->delete();
        Journal::whereIn('code', ['JIH', 'JMB', 'JSP'])->delete();
        foreach ([
            ['IW', 'I Nyoman Cahyadi Wijaya', 'Politeknik Negeri Bali', 'JSPP', 'Editor'],
            ['DF', 'Daeng Sani Ferdiansyah', 'Institut Agama Islam Hamzanwadi NW Pancor', 'JSPP', 'Editor'],
            ['HF', 'Hilwa Aliyyah Fiddien', 'Airlangga University', 'JCDDC, JNK, IJOLIDA +1', 'Reviewer'],
            ['ZA', 'Zahra Salsabilla Andira', 'Universitas Airlangga', 'IJOLIDA, IJAS', 'Reviewer'],
            ['PK', 'Pedro Yohanes Kawer', 'Dinas Pariwisata Raja Ampat', 'JSPP', 'Reviewer'],
            ['LB', 'Lukman Ahmadi Bulkaini', 'Politeknik Pariwisata Lombok', 'JSPP', 'Reviewer'],
            ['IN', 'I Gusti Ayu Suci Nurtirtawatty', 'Politeknik Negeri Bali', 'JSPP', 'Reviewer'],
            ['VH', 'Vicky Hanoi', 'Politeknik Negeri Bali', 'JSPP', 'Reviewer'],
            ['IS', 'I Made Subaga', 'Kuta Heritage managed by Accor', 'JSPP', 'Reviewer'],
            ['IA', 'I Ketut Edi Artawan', 'Taco Casa Group', 'JSPP', 'Reviewer'],
            ['FH', 'Faisal Riza Hasbullah', 'Balai Penjaminan Mutu Pendidikan', 'JPTP', 'Reviewer'],
            ['AM', 'Ary Marheni', 'Universitas Hindu Negeri Sugriwa', 'JSPP', 'Reviewer'],
            ['IL', 'I Nengah Laba', 'Universitas Dhyana Pura', 'JSET', 'Reviewer'],
            ['WP', 'Wahyu Pradnyana', 'Magister Pariwisata, Universitas Udayana', 'JSPP', 'Reviewer'],
            ['AW', 'Alvina Wijayanto', 'Universitas Airlangga', 'IJOLIDA', 'Reviewer'],
            ['SH', 'Sadad Halim', 'Manajemen Informatika', 'JASINTEK', 'Reviewer'],
            ['MR', 'Muhammad Rif’ah', 'Universitas Muhammadiyah Makassar', 'JPTP', 'Reviewer'],
        ] as $index => [$initials, $name, $institution, $journals, $role]) {
            TeamMember::firstOrCreate(['name' => $name], compact('initials', 'institution', 'journals', 'role') + ['sort_order' => $index]);
        }
        foreach ([
            'header' => ['Beranda' => '#beranda', 'Jurnal' => '#jurnal', 'Prosiding' => '/prosiding', 'Book Chapter' => 'https://penerbityaguwipa.com/catalog', 'Reputable Journal' => '/reputable-journals', 'Manajemen' => '#pengelola'],
            'footer_important' => ['Denpasar Institute' => '#kontak', 'Daftar Jurnal' => '#jurnal', 'Tentang Kami' => '#kontak', 'Konsultan' => '#kontak', 'Bursa SDM' => '#kontak', 'GRCS Club' => '#kontak', 'Event' => '#kontak', 'Kontak Kami' => '#kontak'],
            'footer_navigation' => ['Beranda' => '#beranda', 'Daftar Jurnal' => '#jurnal', 'Tentang Kami' => '#kontak', 'Portal Anggota' => '#kontak'],
        ] as $placement => $links) {
            $index = 0;
            foreach ($links as $label => $url) {
                PortalLink::updateOrCreate(compact('placement', 'label'), ['url' => $url, 'sort_order' => $index++, 'is_published' => true]);
            }
        }
        PortalLink::where('placement', 'header')->whereIn('label', ['Daftar Jurnal', 'Crashiding', 'Croshiding', 'Jurnal Manajemen', 'Reputable Jurnal'])->delete();

        foreach ([
            ['ICST', 'International Conference on Science and Technology', 'IT & Computer Science', '978-623-8011-01-4', 'Denpasar Institute', '2026', 'Denpasar, Bali', 'https://ejournal.denpasarinstitute.com/index.php/ICST', 'https://ejournal.denpasarinstitute.com/index.php/ICST/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'others' => 'https://scholar.google.com/']],
            ['ICTH', 'International Conference on Tourism and Hospitality', 'Tourism & Hospitality', '978-623-8011-02-1', 'Denpasar Institute', '2026', 'Denpasar, Bali', 'https://ejournal.denpasarinstitute.com/index.php/ICTH', 'https://ejournal.denpasarinstitute.com/index.php/ICTH/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881', 'sinta' => 'https://sinta.kemdiktisaintek.go.id/']],
            ['SNRI', 'Seminar Nasional Riset & Inovasi Berkelanjutan', 'Interdisciplinary', '978-623-8011-03-8', 'Denpasar Institute', '2026', 'Online / Hybrid', 'https://ejournal.denpasarinstitute.com/index.php/SNRI', 'https://ejournal.denpasarinstitute.com/index.php/SNRI/issue/current', ['garuda' => 'https://garuda.kemdiktisaintek.go.id/publisher/view/1881']],
        ] as $index => [$code, $title, $category, $isbnIssn, $organizer, $eventDate, $location, $detailUrl, $proceedingUrl, $indexingLinks]) {
            Proceeding::firstOrCreate(['code' => $code], [
                'title' => $title,
                'category_id' => $categories[$category],
                'description' => $title.' menghimpun makalah ilmiah hasil konferensi dan seminar akademik.',
                'isbn_issn' => $isbnIssn,
                'organizer' => $organizer,
                'event_date' => $eventDate,
                'location' => $location,
                'publisher' => 'Denpasar Institute Press',
                'indexing_links' => $indexingLinks,
                'detail_url' => $detailUrl,
                'proceeding_url' => $proceedingUrl,
                'sort_order' => $index,
                'is_published' => true,
            ]);
        }

        foreach ([
            ['The Hotel School', 'MITRA INDUSTRI', 1, 0],
            ['Four Star by Trans Hotel', 'MITRA INDUSTRI', 1, 1],
            ['Ausbildung', 'MITRA INDUSTRI', 1, 2],
            ['Amnaya Resort Bali', 'MITRA INDUSTRI', 1, 3],
            ['Marriott International', 'MITRA INDUSTRI', 1, 4],
            ['Denpasar Institute Press', 'MITRA AKADEMIK', 1, 5],
            ['GCOM Education', 'MITRA INTERNASIONAL', 2, 0],
            ['Bursa SDM Indonesia', 'MITRA INTERNASIONAL', 2, 1],
            ['Bali Language Art & Culture', 'MITRA INTERNASIONAL', 2, 2],
            ['TAFE', 'MITRA INTERNASIONAL', 2, 3],
            ['The Hotel School Sydney', 'MITRA INTERNASIONAL', 2, 4],
            ['Ausbildung Jerman', 'MITRA INTERNASIONAL', 2, 5],
        ] as [$name, $category, $rowNumber, $sortOrder]) {
            Partner::firstOrCreate(['name' => $name], [
                'category' => $category,
                'row_number' => $rowNumber,
                'sort_order' => $sortOrder,
                'is_published' => true,
            ]);
        }
    }
}
