<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Journal;
use App\Models\PortalLink;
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
        $categories = collect(['Ekonomi & Bisnis', 'Ilmu Hukum', 'Sosial & Politik', 'Kedokteran & Kesehatan', 'Teknik & Sains', 'Pariwisata', 'Bahasa dan Sastra', 'Pendidikan'])
            ->mapWithKeys(fn (string $name, int $index): array => [$name => Category::firstOrCreate(['name' => $name], ['sort_order' => $index])->id]);
        foreach ([
            ['JSET', 'Jurnal SDM dan Ekonomi Terapan', 'Ekonomi & Bisnis'],
            ['JPTP', 'Jurnal Pendidikan dan Teknologi Pembelajaran', 'Pendidikan'],
            ['JSEA', 'Jurnal Sains Ekonomi dan Akuntansi', 'Ekonomi & Bisnis'],
            ['JSPP', 'Jurnal Sains Pariwisata dan Perhotelan', 'Pariwisata'],
            ['JUNEK', 'Jurnal Neraca Keadilan', 'Ilmu Hukum'],
            ['JASINTEK', 'Jurnal Aplikasi dan Inovasi IPTEK', 'Teknik & Sains'],
            ['JSDKA', 'Jurnal Sains Data dan Kecerdasan Artifisial', 'Teknik & Sains'],
            ['JKTSA', 'Journal of Komputasi Terapan dan Sistem Aplikasi', 'Teknik & Sains'],
            ['JHPSM', 'Journal of Health Promotion and Service Management', 'Kedokteran & Kesehatan'],
            ['JCDDC', 'Journal of Creative Design and Digital Communication', 'Ilmu Hukum'],
            ['IJOLIDA', 'International Journal of Linguistics and Discourse Analytics', 'Bahasa dan Sastra'],
            ['IJAS', 'International Journal of Art and Socio-Cultural Studies', 'Sosial & Politik'],
        ] as $index => [$code, $title, $category]) {
            Journal::firstOrCreate(['code' => $code], ['title' => $title, 'category_id' => $categories[$category], 'description' => $title.' merupakan wadah publikasi penelitian dan kajian ilmiah. Deskripsi contoh dapat diperbarui melalui backoffice.', 'sort_order' => $index]);
        }
        Journal::where('code', 'JCDDC')->update(['category_id' => $categories['Ilmu Hukum']]);
        Category::where('name', 'Lain-lain')->delete();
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
            'header' => ['Beranda' => '#beranda', 'Jurnal' => '#jurnal', 'Croshiding' => '#croshiding', 'Book Chapter' => '#book-chapter', 'Reputable Journal' => '/reputable-journals', 'Manajemen' => '#pengelola'],
            'footer_important' => ['Denpasar Institute' => '#kontak', 'Daftar Jurnal' => '#jurnal', 'Tentang Kami' => '#kontak', 'Konsultan' => '#kontak', 'Bursa SDM' => '#kontak', 'GRCS Club' => '#kontak', 'Event' => '#kontak', 'Kontak Kami' => '#kontak'],
            'footer_navigation' => ['Beranda' => '#beranda', 'Daftar Jurnal' => '#jurnal', 'Tentang Kami' => '#kontak', 'Portal Anggota' => '#kontak'],
        ] as $placement => $links) {
            $index = 0;
            foreach ($links as $label => $url) {
                PortalLink::updateOrCreate(compact('placement', 'label'), ['url' => $url, 'sort_order' => $index++, 'is_published' => true]);
            }
        }
        PortalLink::where('placement', 'header')->whereIn('label', ['Daftar Jurnal', 'Crashiding', 'Jurnal Manajemen', 'Reputable Jurnal'])->delete();
    }
}
