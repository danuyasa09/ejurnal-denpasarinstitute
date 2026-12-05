<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings->hero_subtitle }}">
    <title>{{ $settings->hero_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="beranda">
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><defs>
        <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></symbol>
        <symbol id="i-book" viewBox="0 0 24 24"><path d="M12 5v15M3 4c4-1 6 0 9 2 3-2 5-3 9-2v15c-4-1-6 0-9 2-3-2-5-3-9-2Z"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-3a8 8 0 0 1 16 0v3"/></symbol>
        <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
        <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></symbol>
        <symbol id="i-building" viewBox="0 0 24 24"><path d="m2 8 10-6 10 6ZM4 21h16M6 10v8m6-8v8m6-8v8"/></symbol>
        <symbol id="i-filter" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/><circle cx="8" cy="6" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="9" cy="18" r="2"/></symbol>
        <symbol id="i-send" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4ZM11 13 22 2"/></symbol>
    </defs></svg>
    <div class="topbar"><div class="site-container flex items-center justify-between gap-4"><div class="flex items-center gap-4"><span><svg class="icon"><use href="#i-pin"/></svg> {{ $settings->location }}</span><span class="top-email"><svg class="icon"><use href="#i-mail"/></svg> {{ $settings->email }}</span></div><div class="flex items-center gap-5"><a href="{{ $settings->member_url ?: '#kontak' }}"><svg class="icon"><use href="#i-user"/></svg> Portal Anggota</a><div class="social-links">@foreach ($links->get('social', collect()) as $link)<a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ $link->label }}</a> @endforeach</div></div></div></div>
    <header class="main-header"><div class="site-container header-content">
        <x-portal-brand :settings="$settings" />
        <button class="mobile-toggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Navigasi utama">@foreach ($links->get('header', collect()) as $link)<a href="{{ $link->url }}" @class(['active' => $loop->first])>{{ $link->label }}</a>@endforeach</nav>
        <div class="header-actions"><span class="language">🇮🇩 Indonesia</span><a class="button button-blue search-jump" href="#jurnal">Cari Jurnal <svg class="icon"><use href="#i-search"/></svg></a></div>
    </div></header>
    <main>
        <section class="hero">
            <img class="hero-background" src="{{ $settings->banner ? Storage::disk('public')->url($settings->banner) : asset('images/academic-banner.jpg') }}" alt="" fetchpriority="high">
            <div class="hero-content site-container"><span class="hero-label"><svg class="icon"><use href="#i-book"/></svg> PORTAL AKADEMIK</span><h1>{{ $settings->hero_title }}</h1><p>{{ $settings->hero_subtitle }}</p><div class="flex flex-wrap justify-center gap-3"><a class="button button-white" href="#jurnal"><svg class="icon"><use href="#i-book"/></svg> Jelajahi Jurnal</a>@if ($settings->submission_url)<a class="button button-red" href="{{ $settings->submission_url }}" target="_blank" rel="noopener noreferrer">Kirim Naskah</a>@else<button class="button button-red" data-notice="Tautan pengiriman naskah belum tersedia."><svg class="icon"><use href="#i-send"/></svg> Kirim Naskah</button>@endif</div><small>{{ $settings->hero_note }}</small></div>
        </section>
        <section id="jurnal" class="catalog site-container" aria-label="Katalog jurnal">
            <div class="search-panel"><label class="search-field"><svg class="icon"><use href="#i-search"/></svg><input id="journal-search" type="search" placeholder="Cari jurnal berdasarkan judul, singkatan, atau ISSN..." aria-label="Cari jurnal"></label><div class="category-row"><strong>Kategori:</strong><div class="category-buttons"><button class="chip selected" data-category="Semua Bidang">Semua Bidang</button>@foreach ($categories as $category)<button class="chip" data-category="{{ $category->name }}">{{ $category->name }}</button>@endforeach</div><button id="reset-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter"/></svg> Reset Filter</button></div></div>
            <p class="results-text" id="result-count">{{ $journals->count() }} jurnal tersedia.</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="journal-grid">
                @foreach ($journals as $journal)
                    <article class="journal-card" data-category="{{ $journal->category?->name }}" data-title="{{ $journal->title }} {{ $journal->code }} {{ $journal->issn }}"><img src="{{ $journal->cover ? Storage::disk('public')->url($journal->cover) : asset('images/journal-dummy.jpg') }}" alt="Sampul {{ $journal->title }}" class="journal-cover" loading="lazy"><div class="journal-info"><div class="journal-meta"><span>{{ $journal->code }}</span><small>{{ $journal->issn ?: 'OJS Portal' }}</small></div><h2>{{ $journal->title }}</h2><p>{{ $journal->description }}</p><div class="journal-actions"><button class="outline-button" data-detail-title="{{ $journal->title }}" data-detail-description="{{ $journal->description }}" data-detail-category="{{ $journal->category?->name }}">Selengkapnya</button>@if ($journal->ojs_url)<a class="solid-button" href="{{ $journal->ojs_url }}" target="_blank" rel="noopener noreferrer">Kunjungi</a>@else<button class="solid-button" data-notice="Alamat OJS untuk {{ $journal->code }} belum ditambahkan.">Kunjungi</button>@endif</div></div></article>
                @endforeach
            </div>
            <p id="empty-state" hidden>Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.</p>
            <nav class="pagination" aria-label="Halaman katalog"><button id="previous-page">‹ Sebelum</button><span id="page-buttons" class="flex gap-2">@for ($number = 1; $number <= max(1, (int) ceil($journals->count() / 9)); $number++)<button data-page="{{ $number }}" @class(['current' => $number === 1]) aria-label="Halaman {{ $number }}">{{ $number }}</button>@endfor</span><button id="next-page">Lanjut ›</button></nav>
        </section>
        <section class="team-section" id="pengelola"><div class="site-container"><span class="section-label"><svg class="icon"><use href="#i-user"/></svg> JURNAL MANAJEMEN</span><div class="team-heading"><div><h2>Dewan Editor & Reviewer</h2><p>Jajaran Editor dan Reviewer profesional yang menjaga standar kualitas publikasi<br class="desktop-break"> ilmiah di lingkungan {{ $settings->site_name }}.</p></div><div class="team-filters"><button class="chip selected" data-role="all">♙ Semua ({{ $members->count() }})</button><button class="chip" data-role="Editor">♙ Editor ({{ $members->where('role', 'Editor')->count() }})</button><button class="chip" data-role="Reviewer">♙ Reviewer ({{ $members->where('role', 'Reviewer')->count() }})</button>@if ($settings->manager_url)<a class="button button-red manager-button" href="{{ $settings->manager_url }}" target="_blank" rel="noopener noreferrer">▣ FORM PENGELOLA</a>@else<button class="button button-red manager-button" data-notice="Formulir pendaftaran pengelola belum tersedia.">▣ FORM PENGELOLA</button>@endif</div></div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($members as $member)
                    <article class="person-card {{ $member->role === 'Editor' ? 'is-editor' : '' }}" data-person-role="{{ $member->role }}"><div class="avatar">@if ($member->photo)<img class="avatar-photo" src="{{ Storage::disk('public')->url($member->photo) }}" alt="{{ $member->name }}" loading="lazy">@else<span>{{ $member->initials }}</span><div class="avatar-shoulders"></div>@endif<i><svg class="icon"><use href="#i-user"/></svg></i></div><span class="role-badge">♙ {{ $member->role }}</span><h3>{{ $member->name }}</h3><p><svg class="icon"><use href="#i-building"/></svg> {{ $member->institution }}</p><small><svg class="icon"><use href="#i-book"/></svg> {{ $member->journals }}</small></article>
                @endforeach
            </div>
        </div></section>
    </main>
    <footer id="kontak"><div class="site-container footer-grid"><div><x-portal-brand :settings="$settings" /><p>{{ $settings->footer_description }}</p><a href="#kontak"><svg class="icon red-icon"><use href="#i-pin"/></svg> {{ $settings->location }}</a><a href="mailto:{{ $settings->email }}"><svg class="icon red-icon"><use href="#i-mail"/></svg> {{ $settings->email }}</a></div><div><h3>Tautan Penting</h3><div class="footer-links">@foreach ($links->get('footer_important', collect()) as $link)<a href="{{ $link->url }}">{{ $link->label }}</a>@endforeach</div></div><div><h3>Navigasi Portal</h3>@foreach ($links->get('footer_navigation', collect()) as $link)<a href="{{ $link->url }}">{{ $link->label }}</a>@endforeach</div><div><p>{{ $settings->footer_note }}</p></div></div><div class="copyright">© {{ date('Y') }} {{ $settings->site_name }}. Semua Hak Cipta Dilindungi.</div></footer>
    <dialog id="detail-dialog"><button class="dialog-close" aria-label="Tutup detail">×</button><span class="section-label">PROFIL JURNAL</span><h2 id="detail-title"></h2><p id="detail-category"></p><p id="detail-description"></p></dialog>
    <div id="toast" role="status" hidden></div>
</body>
</html>
