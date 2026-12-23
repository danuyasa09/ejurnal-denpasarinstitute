<!DOCTYPE html>
<html lang="id" class="theme-light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings->hero_subtitle }}">
    <title>{{ $settings->hero_title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($bookPage ?? false)
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote-lite.min.css">
    @endif
</head>

@php($isSubPage = ($reputablePage ?? false) || ($proceedingPage ?? false) || ($bookPage ?? false) || ($bookDetailPage ?? false))
<body @if (! $isSubPage) id="beranda" @endif>
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <symbol id="i-search" viewBox="0 0 24 24">
                <circle cx="10.5" cy="10.5" r="6.5" />
                <path d="m16 16 5 5" />
            </symbol>
            <symbol id="i-book" viewBox="0 0 24 24">
                <path d="M12 5v15M3 4c4-1 6 0 9 2 3-2 5-3 9-2v15c-4-1-6 0-9 2-3-2-5-3-9-2Z" />
            </symbol>
            <symbol id="i-user" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 21v-3a8 8 0 0 1 16 0v3" />
            </symbol>
            <symbol id="i-pin" viewBox="0 0 24 24">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
                <circle cx="12" cy="10" r="2.5" />
            </symbol>
            <symbol id="i-mail" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path d="m3 6 9 7 9-7" />
            </symbol>
            <symbol id="i-filter" viewBox="0 0 24 24">
                <path d="M3 6h18M3 12h18M3 18h18" />
                <circle cx="8" cy="6" r="2" />
                <circle cx="16" cy="12" r="2" />
                <circle cx="9" cy="18" r="2" />
            </symbol>
            <symbol id="i-send" viewBox="0 0 24 24">
                <path d="m22 2-7 20-4-9-9-4ZM11 13 22 2" />
            </symbol>
        </defs>
    </svg>
    <div class="topbar">
        <div class="site-container flex items-center justify-between gap-4">
            <div class="flex items-center gap-4"><span><svg class="icon">
                        <use href="#i-pin" />
                    </svg> {{ $settings->location }}</span><span class="top-email"><svg class="icon">
                        <use href="#i-mail" />
                    </svg> {{ $settings->email }}</span></div>
            <div class="flex items-center gap-5"><a href="{{ $settings->member_url ?: '#kontak' }}"><svg class="icon">
                        <use href="#i-user" />
                    </svg> Portal Anggota</a>
                <div class="social-links">@foreach ($links->get('social', collect()) as $link)<a href="{{ $link->url }}"
                target="_blank" rel="noopener noreferrer">{{ $link->label }}</a> @endforeach</div>
            </div>
        </div>
    </div>
    <header class="main-header">
        <div class="site-container header-content">
            <x-portal-brand :settings="$settings" />
            <button class="mobile-toggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
            <nav class="main-nav" aria-label="Navigasi utama">
                @foreach ($links->get('header', collect()) as $link)
                    @if ($link->isManagementLink())
                        <a href="{{ $isSubPage ? route('home').'?role=Editor#pengelola' : '#pengelola' }}" data-nav-role="Editor">Editor</a><a href="{{ $isSubPage ? route('home').'?role=Reviewer#pengelola' : '#pengelola' }}" data-nav-role="Reviewer">Reviewer</a>
                    @else
                        @php($resolvedNavUrl = $link->resolveNavigationUrl($isSubPage))
                        @php($isExternalNav = str_starts_with($resolvedNavUrl, 'http') && ! str_starts_with($resolvedNavUrl, url('/')))
                        <a href="{{ $resolvedNavUrl }}" @class(['active' => (($reputablePage ?? false) && $link->isReputableLink()) || (($proceedingPage ?? false) && $link->isProceedingLink()) || ((($bookPage ?? false) || ($bookDetailPage ?? false)) && $link->isBookLink())])@if ($isExternalNav) target="_blank" rel="noopener noreferrer"@endif>{{ $link->label }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="header-actions">
                <div class="language-menu"><button class="language-trigger" type="button" aria-expanded="false"
                        aria-haspopup="listbox" aria-label="Pilih bahasa"><span class="language-flag"
                            aria-hidden="true"></span><span class="language-current">Indonesia</span><svg
                            class="language-chevron" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" />
                        </svg></button>
                    <div class="language-options" role="listbox" aria-label="Pilih bahasa"><button
                            class="language-option selected" type="button" role="option" aria-selected="true"
                            data-language="id"><span class="flag-id"
                                aria-hidden="true"></span><span>Indonesia</span><span
                                class="language-check">✓</span></button><button class="language-option" type="button"
                            role="option" aria-selected="false" data-language="en"><span class="flag-gb"
                                aria-hidden="true"></span><span>English</span><span
                                class="language-check">✓</span></button></div>
                </div><button class="theme-toggle" type="button" aria-label="Aktifkan mode gelap"
                    title="Ganti tema"><span class="theme-icon">☾</span></button><a
                    class="button button-blue search-jump"
                    href="{{ ($reputablePage ?? false) ? '#reputable-search' : (($proceedingPage ?? false) ? '#proceeding-search' : (($bookPage ?? false) ? '#book-search' : (($bookDetailPage ?? false) ? route('books.index') . '#book-search' : '#jurnal'))) }}">{{ ($proceedingPage ?? false) ? 'Cari Prosiding' : ((($bookPage ?? false) || ($bookDetailPage ?? false)) ? 'Cari Buku' : 'Cari Jurnal') }} <svg
                        class="icon">
                        <use href="#i-search" />
                    </svg></a>
            </div>
        </div>
    </header>
    <main>
        @if ($showHomePage ?? true)
        @php($heroBackgrounds = $settings->heroBackgroundUrls())
        <section class="hero" data-background-images='@json($heroBackgrounds, JSON_UNESCAPED_SLASHES)'>
            <div class="hero-background hero-background-current is-active" aria-hidden="true"
                style="background-image: url('{{ $heroBackgrounds[0] }}')"></div>
            <div class="hero-background hero-background-next" aria-hidden="true"></div>
            <div class="hero-content site-container">
                <div class="hero-copy">
                    <h1>{{ $settings->hero_title }}</h1>
                    <p>{{ $settings->hero_subtitle }}</p>
                    <div class="flex flex-wrap gap-3"><a class="button button-white" href="#jurnal"><svg class="icon">
                                <use href="#i-book" />
                            </svg> Jelajahi Jurnal</a><button type="button" class="button button-accent"
                            id="open-submission-modal"><svg class="icon">
                                <use href="#i-send" />
                            </svg> Kirim Naskah</button></div><small>{{ $settings->hero_note }}</small>
                </div>
            </div>
        </section>
        <section id="jurnal" class="catalog site-container" aria-label="Katalog jurnal">
            <div class="section-heading">
                <h2>Jelajahi Jurnal</h2>
                <p>Temukan publikasi ilmiah sesuai bidang minat Anda.</p>
            </div>
            <div class="search-panel"><label class="search-field"><svg class="icon">
                        <use href="#i-search" />
                    </svg><input id="journal-search" type="search"
                        placeholder="Cari jurnal berdasarkan judul, singkatan, atau ISSN..."
                        aria-label="Cari jurnal"></label>
                <div class="category-row"><strong>Kategori:</strong>
                    <div class="category-buttons">
                        <button class="chip selected" data-category="Semua Bidang">Semua Bidang</button>
                        @foreach ($categories as $category)
                            <button class="chip" data-category="{{ $category->name }}">{{ $category->name }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="category-row"><strong>Pengindex:</strong>
                    <div class="category-buttons">
                        <button class="chip selected" data-catalog-indexer="all">Semua Pengindex</button>
                        @foreach ($indexingFilters ?? \App\Models\Journal::INDEXING_OPTIONS as $indexerKey => $indexerLabel)
                            <button class="chip" data-catalog-indexer="{{ $indexerKey }}">{{ $indexerLabel }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="filter-actions" style="flex-wrap:wrap;align-items:center;gap:9px;"><button id="reset-filters" class="chip filter-button"><svg class="icon">
                            <use href="#i-filter" />
                        </svg> Reset Filter</button><button type="button" class="chip" data-nav-role="Editor" data-quick-role="Editor">Editor
                        ({{ $members->where('role', 'Editor')->count() }})</button><button type="button" class="chip" data-nav-role="Reviewer" data-quick-role="Reviewer">Reviewer
                        ({{ $members->where('role', 'Reviewer')->count() }})</button><button type="button"
                        class="button button-red manager-button" data-open-manager-form>Daftar</button></div>
            </div>
            <p class="results-text" id="result-count">{{ $journals->count() }} jurnal tersedia.</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="journal-grid"
                data-auto-shuffle="{{ $settings->journal_auto_shuffle ? 'true' : 'false' }}"
                data-shuffle-interval="{{ $settings->journalShuffleIntervalSeconds() * 1000 }}">
                @foreach ($journals as $journal)
                    <x-journal-card :journal="$journal" />
                @endforeach
            </div>
            <div id="empty-state" class="empty-state" hidden>
                <p id="empty-state-text">Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.</p><button
                    type="button" class="button button-outline" id="empty-reset-catalog">Tampilkan semua jurnal</button>
            </div>
            <nav class="pagination" aria-label="Halaman katalog"><button id="previous-page">‹ Sebelum</button><span
                    id="page-buttons"
                    class="flex gap-2">@for ($number = 1; $number <= max(1, (int) ceil($journals->count() / 9)); $number++)<button
                        data-page="{{ $number }}" @class(['current' => $number === 1])
                    aria-label="Halaman {{ $number }}">{{ $number }}</button>@endfor</span><button
                    id="next-page">Lanjut ›</button></nav>
        </section>
        @endif
        @if ($reputablePage ?? false)
            <section id="reputable-journal" class="reputable-page">
                <div class="site-container">
                    <div class="reputable-heading">
                        <div class="section-heading">
                            <h2>Reputable Journal</h2>
                            <p>Jelajahi jurnal bereputasi nasional dan internasional.</p>
                        </div>
                        <button type="button" class="button button-red manager-button" id="open-reputable-form">Ajukan Jurnal</button>
                    </div>
                    @if (session('reputable_success'))
                        <div class="manager-alert manager-alert-success" role="status">{{ session('reputable_success') }}</div>
                    @endif
                    <div class="search-panel reputable-search-panel">
                        <label class="search-field">
                            <svg class="icon"><use href="#i-search" /></svg>
                            <input id="reputable-search" type="search" placeholder="Cari jurnal berdasarkan judul, singkatan, atau ISSN..." aria-label="Cari reputable journal">
                        </label>
                        <div class="category-row"><strong>Pengindex:</strong>
                            <div class="reputable-filters category-buttons" role="group" aria-label="Filter pengindex reputable journal">
                                <button type="button" class="chip selected" data-reputable-filter="all">Semua Pengindex</button>
                                @foreach ($indexingFilters ?? \App\Models\Journal::INDEXING_OPTIONS as $indexerKey => $indexerLabel)
                                    <button type="button" class="chip" data-reputable-filter="{{ $indexerKey }}" data-indexer-label="{{ $indexerLabel }}">{{ $indexerLabel }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button id="reset-reputable-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
                        </div>
                    </div>
                    <p class="results-text" id="reputable-result-count">{{ $reputableJournals->count() }} jurnal tersedia.</p>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="reputable-grid">
                        @foreach ($reputableJournals as $journal)
                            <x-journal-card :journal="$journal" :is-reputable-page="true" />
                        @endforeach
                    </div>
                    <div id="reputable-empty" @class(['reputable-empty' => $reputableJournals->isEmpty()]) @if ($reputableJournals->isNotEmpty()) hidden @endif>
                        <p id="reputable-empty-text">Belum ada jurnal bereputasi yang sesuai filter.</p>
                        <div class="empty-actions">
                            <button type="button" class="button button-outline" id="empty-reset-reputable">Tampilkan semua jurnal</button>
                            <button type="button" class="button button-red" id="empty-open-reputable">Ajukan Jurnal</button>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        @if ($proceedingPage ?? false)
            <section id="prosiding" class="reputable-page">
                <div class="site-container">
                    <div class="section-heading">
                        <h2>Prosiding</h2>
                        <p>Telusuri kumpulan prosiding seminar, konferensi, dan simposium ilmiah.</p>
                    </div>
                    <div class="search-panel">
                        <label class="search-field">
                            <svg class="icon"><use href="#i-search" /></svg>
                            <input id="proceeding-search" type="search" placeholder="Cari prosiding berdasarkan judul, singkatan, atau ISBN/ISSN..." aria-label="Cari prosiding">
                        </label>
                        <div class="category-row"><strong>Kategori:</strong>
                            <div class="category-buttons" role="group" aria-label="Filter kategori prosiding">
                                <button type="button" class="chip selected" data-proceeding-category="Semua Bidang">Semua Bidang</button>
                                @foreach ($categories as $category)
                                    <button type="button" class="chip" data-proceeding-category="{{ $category->name }}">{{ $category->name }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="category-row"><strong>Pengindex:</strong>
                            <div class="category-buttons" role="group" aria-label="Filter pengindex prosiding">
                                <button type="button" class="chip selected" data-proceeding-indexer="all">Semua Pengindex</button>
                                @foreach ($indexingFilters ?? \App\Models\Proceeding::defaultIndexingOptions() as $indexerKey => $indexerLabel)
                                    <button type="button" class="chip" data-proceeding-indexer="{{ $indexerKey }}" data-indexer-label="{{ $indexerLabel }}">{{ $indexerLabel }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="button" id="reset-proceeding-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
                        </div>
                    </div>
                    <p class="results-text" id="proceeding-result-count">{{ ($proceedings ?? collect())->count() }} prosiding tersedia.</p>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3" id="proceeding-grid">
                        @foreach (($proceedings ?? collect()) as $proceeding)
                            <x-proceeding-card :proceeding="$proceeding" />
                        @endforeach
                    </div>
                    <div id="proceeding-empty" @class(['reputable-empty' => ($proceedings ?? collect())->isEmpty()]) @if (($proceedings ?? collect())->isNotEmpty()) hidden @endif>
                        <p id="proceeding-empty-text">Belum ada prosiding yang sesuai filter.</p>
                        <div class="empty-actions">
                            <button type="button" class="button button-outline" id="empty-reset-proceeding">Tampilkan semua prosiding</button>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        @if (($bookPage ?? false) || ($bookDetailPage ?? false))
            <style>
                .book-page-heading { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
                .book-page-heading .section-heading { margin-bottom: 0; }
                .book-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
                @media (max-width: 1120px) { .book-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
                @media (max-width: 760px) { .book-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; } }
                @media (max-width: 460px) { .book-grid { grid-template-columns: 1fr; } }
                .book-card { background: var(--surface); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); }
                [data-theme="dark"] .book-card { box-shadow: 0 4px 16px rgba(0, 0, 0, .28); }
                .book-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(15, 23, 42, .12); border-color: var(--red); }
                [data-theme="dark"] .book-card:hover { box-shadow: 0 14px 30px rgba(0, 0, 0, .42); }
                .book-cover-wrap { position: relative; aspect-ratio: 3 / 4; background: var(--surface-soft); display: flex; align-items: center; justify-content: center; padding: 18px; overflow: hidden; border-bottom: 1px solid var(--line); }
                .book-cover-img { width: 100%; height: 100%; object-fit: contain; border-radius: 6px; filter: drop-shadow(0 8px 16px rgba(15, 23, 42, .18)); transition: transform .28s ease; }
                .book-card:hover .book-cover-img { transform: scale(1.04); }
                .book-body { padding: 16px; display: flex; flex-direction: column; flex: 1; gap: 8px; }
                .book-cat-pill { display: inline-flex; align-self: flex-start; font-size: .7rem; font-weight: 600; padding: 3px 10px; border-radius: 999px; background: var(--blue-pale); color: var(--blue-deep); }
                .book-title { font-size: .95rem; font-weight: 700; line-height: 1.45; color: var(--ink); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 4.1em; }
                .book-title a { color: inherit; text-decoration: none; }
                .book-title a:hover { color: var(--red); }
                .book-footer { margin-top: auto; padding-top: 12px; border-top: 1px dashed var(--line); display: flex; flex-direction: column; gap: 10px; }
                .book-price-row { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
                .book-price-label { font-size: .72rem; color: var(--muted); font-weight: 500; text-transform: uppercase; letter-spacing: .04em; }
                .book-price { font-size: 1.05rem; font-weight: 800; color: var(--red); }
                .book-cta { display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 9px 14px; border-radius: 10px; font-size: .82rem; font-weight: 600; text-decoration: none; background: var(--blue); color: #fff; transition: filter .18s ease, transform .18s ease; }
                [data-theme="dark"] .book-cta { color: #09131f; font-weight: 700; }
                .book-cta:hover { filter: brightness(1.08); color: #fff; }
                [data-theme="dark"] .book-cta:hover { color: #09131f; }
                .book-breadcrumb { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: .84rem; color: var(--muted); margin-bottom: 18px; }
                .book-breadcrumb a { color: var(--blue); text-decoration: none; font-weight: 500; }
                .book-breadcrumb a:hover { text-decoration: underline; }
                .book-detail-card { background: var(--surface); border: 1px solid var(--line); border-radius: 20px; padding: 28px; display: grid; grid-template-columns: minmax(240px, 320px) minmax(0, 1fr); gap: 32px; align-items: start; box-shadow: 0 4px 20px rgba(15, 23, 42, .05); }
                [data-theme="dark"] .book-detail-card { box-shadow: 0 8px 26px rgba(0, 0, 0, .32); }
                @media (max-width: 820px) { .book-detail-card { grid-template-columns: 1fr; padding: 20px; gap: 22px; } }
                .book-detail-cover-box { background: var(--surface-soft); border: 1px solid var(--line); border-radius: 16px; padding: 22px; display: flex; align-items: center; justify-content: center; aspect-ratio: 3 / 4; }
                .book-detail-cover-box img { width: 100%; height: 100%; object-fit: contain; border-radius: 8px; filter: drop-shadow(0 12px 24px rgba(15, 23, 42, .22)); }
                .book-detail-title { font-size: clamp(1.35rem, 2.4vw, 1.85rem); font-weight: 800; line-height: 1.3; color: var(--ink); margin: 10px 0 14px; }
                .book-detail-price-box { display: inline-flex; align-items: baseline; gap: 12px; padding: 12px 18px; border-radius: 14px; background: var(--red-pale); border: 1px solid var(--red); margin-bottom: 20px; }
                .book-detail-price-box .book-price { font-size: 1.45rem; }
                .book-specs-table { width: 100%; border-collapse: collapse; margin-bottom: 22px; font-size: .9rem; }
                .book-specs-table tr { border-bottom: 1px solid var(--line); }
                .book-specs-table th { text-align: left; padding: 10px 12px 10px 0; color: var(--muted); font-weight: 600; width: 190px; vertical-align: top; }
                .book-specs-table td { padding: 10px 0; color: var(--ink); font-weight: 500; }
                @media (max-width: 540px) { .book-specs-table th { width: 130px; } }
                .book-detail-actions { display: flex; flex-wrap: wrap; gap: 12px; }
                .book-synopsis-card { margin-top: 24px; background: var(--surface); border: 1px solid var(--line); border-radius: 20px; padding: 26px 28px; box-shadow: 0 2px 12px rgba(15, 23, 42, .04); }
                [data-theme="dark"] .book-synopsis-card { box-shadow: 0 6px 20px rgba(0, 0, 0, .26); }
                .book-synopsis-card h3 { font-size: 1.15rem; font-weight: 700; color: var(--ink); margin-bottom: 14px; }
                .book-synopsis-card p { color: var(--ink); opacity: .9; line-height: 1.75; margin-bottom: 12px; font-size: .94rem; }
                .book-synopsis-card p:last-child { margin-bottom: 0; }
                .book-related-wrap { margin-top: 38px; }
                .book-related-wrap h3 { font-size: 1.25rem; font-weight: 800; color: var(--ink); margin-bottom: 16px; }
            </style>
        @endif
        @if ($bookPage ?? false)
            <section id="buku" class="reputable-page" aria-label="Katalog buku">
                <div class="site-container">
                    <div class="book-page-heading">
                        <div class="section-heading">
                            <h2 id="book-page-title">Katalog Buku</h2>
                            <p id="book-page-subtitle">Koleksi buku referensi, buku ajar, dan monograf ilmiah terbitan {{ $settings->site_name }}.</p>
                        </div>
                        <button type="button" class="button button-red manager-button" id="open-book-form">Ajukan Katalog</button>
                    </div>
                    @if (session('book_success'))
                        <div class="manager-alert manager-alert-success" role="status">{{ session('book_success') }}</div>
                    @endif
                    <div class="search-panel">
                        <label class="search-field">
                            <svg class="icon"><use href="#i-search" /></svg>
                            <input id="book-search" type="search" placeholder="Cari buku berdasarkan judul, penulis, atau ISBN..." aria-label="Cari buku">
                        </label>
                        @if (($bookCategories ?? collect())->isNotEmpty())
                            <div class="category-row"><strong id="book-category-filter-label">Kategori:</strong>
                                <div class="category-buttons" role="group" aria-label="Filter kategori buku">
                                    <button type="button" class="chip selected" data-book-category="all">Semua Kategori</button>
                                    @foreach ($bookCategories as $bookCat)
                                        <button type="button" class="chip" data-book-category="{{ $bookCat }}">{{ $bookCat }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="category-row"><strong id="book-price-filter-label">Rentang Harga:</strong>
                            <div class="category-buttons" role="group" aria-label="Filter rentang harga buku">
                                <button type="button" class="chip selected" data-book-price="all">Semua Harga</button>
                                <button type="button" class="chip" data-book-price="under-80">&lt; Rp 80.000</button>
                                <button type="button" class="chip" data-book-price="80-100">Rp 80.000 – Rp 100.000</button>
                                <button type="button" class="chip" data-book-price="over-100">&gt; Rp 100.000</button>
                            </div>
                        </div>
                        <div class="category-row"><strong id="book-sort-label">Urutkan:</strong>
                            <div class="category-buttons" role="group" aria-label="Urutkan katalog buku">
                                <button type="button" class="chip selected" data-book-sort="default">Terbaru</button>
                                <button type="button" class="chip" data-book-sort="price-asc">Harga Terendah</button>
                                <button type="button" class="chip" data-book-sort="price-desc">Harga Tertinggi</button>
                                <button type="button" class="chip" data-book-sort="title-asc">Judul A–Z</button>
                            </div>
                        </div>
                        <div class="filter-actions">
                            <button type="button" id="reset-book-filters" class="chip filter-button"><svg class="icon"><use href="#i-filter" /></svg> Reset Filter</button>
                        </div>
                    </div>
                    <p class="results-text" id="book-result-count">{{ ($books ?? collect())->count() }} buku tersedia.</p>
                    <div class="book-grid" id="book-grid">
                        @foreach (($books ?? collect()) as $idx => $book)
                            @php($bookUrl = route('books.show', $book['slug'] ?? ''))
                            <article class="book-card"
                                data-book-index="{{ $idx }}"
                                data-book-category="{{ $book['category'] ?? 'Buku Ilmiah' }}"
                                data-book-title="{{ mb_strtolower(($book['title'] ?? '') . ' ' . ($book['authors'] ?? '') . ' ' . ($book['isbn'] ?? '')) }}"
                                data-book-price="{{ (int) ($book['price'] ?? 0) }}">
                                <a href="{{ $bookUrl }}" class="book-cover-wrap">
                                    <img src="{{ $book['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                                        alt="Sampul {{ $book['title'] ?? 'Buku' }}"
                                        class="book-cover-img"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
                                </a>
                                <div class="book-body">
                                    @if (!empty($book['category']))
                                        <span class="book-cat-pill">{{ $book['category'] }}</span>
                                    @endif
                                    <h3 class="book-title">
                                        <a href="{{ $bookUrl }}">{{ $book['title'] ?? '' }}</a>
                                    </h3>
                                    <div class="book-footer">
                                        <div class="book-price-row">
                                            <span class="book-price-label" data-book-i18n="price">Harga</span>
                                            <span class="book-price">{{ $book['price_formatted'] ?? ($book['price_raw'] ?? 'Hubungi Kami') }}</span>
                                        </div>
                                        <a href="{{ $bookUrl }}" class="book-cta" data-book-i18n="cta">Selengkapnya</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div id="book-empty" class="empty-state" @if (($books ?? collect())->isNotEmpty()) hidden @endif>
                        <p id="book-empty-text">Tidak ada buku yang sesuai dengan pencarian atau filter Anda.</p>
                        <button type="button" class="button button-outline" id="empty-reset-books">Tampilkan semua buku</button>
                    </div>
                    <nav class="pagination" id="book-pagination" aria-label="Halaman katalog buku">
                        <button type="button" id="book-prev-page">‹ Sebelum</button>
                        <span id="book-page-buttons" class="flex flex-wrap gap-2"></span>
                        <button type="button" id="book-next-page">Lanjut ›</button>
                    </nav>
                </div>
            </section>
        @endif
        @if (($bookDetailPage ?? false) && !empty($book))
            <section id="buku-detail" class="reputable-page" aria-label="Detail buku">
                <div class="site-container">
                    <nav class="book-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Beranda</a>
                        <span>›</span>
                        <a href="{{ route('books.index') }}">Katalog Buku</a>
                        <span>›</span>
                        <span>{{ $book['title'] ?? '' }}</span>
                    </nav>

                    <div class="book-detail-card">
                        <div class="book-detail-cover-box">
                            <img src="{{ $book['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                                alt="Sampul {{ $book['title'] ?? 'Buku' }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
                        </div>
                        <div>
                            @if (!empty($book['category']))
                                <span class="book-cat-pill">{{ $book['category'] }}</span>
                            @endif
                            <h1 class="book-detail-title">{{ $book['title'] ?? '' }}</h1>
                            <div class="book-detail-price-box">
                                <span class="book-price-label">Harga</span>
                                @if (!empty($book['discount_price_formatted']))
                                    <span style="text-decoration:line-through;color:var(--muted);font-size:1rem;font-weight:600;">{{ $book['price_formatted'] ?? '' }}</span>
                                    <span class="book-price">{{ $book['discount_price_formatted'] }}</span>
                                @else
                                    <span class="book-price">{{ $book['price_formatted'] ?? ($book['price_raw'] ?? 'Hubungi Kami') }}</span>
                                @endif
                            </div>

                            @if (!empty($book['specs']))
                                <table class="book-specs-table">
                                    <tbody>
                                        @foreach ($book['specs'] as $specKey => $specVal)
                                            <tr>
                                                <th>{{ $specKey }}</th>
                                                <td>{{ $specVal }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            <div class="book-detail-actions">
                                @php($waPrice = !empty($book['discount_price_formatted']) ? $book['discount_price_formatted'] : ($book['price_formatted'] ?? 'Hubungi Kami'))
                                @php($waMessage = rawurlencode("Halo {$settings->site_name}, saya ingin memesan buku:\n\nJudul: " . ($book['title'] ?? '') . "\nHarga: {$waPrice}\n\nMohon informasi ketersediaan dan cara pemesanannya. Terima kasih."))
                                <a href="https://wa.me/6282321327880?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#16a34a;color:#fff;border-color:#16a34a;">Pesan via WA 1 (+62 823-2132-7880)</a>
                                <a href="https://wa.me/6285113119963?text={{ $waMessage }}" target="_blank" rel="noopener noreferrer" class="button" style="background:#059669;color:#fff;border-color:#059669;">Pesan via WA 2 (+62 851-1311-9963)</a>
                                <a href="{{ route('books.index') }}" class="button button-outline">← Kembali ke Katalog Buku</a>
                            </div>
                        </div>
                    </div>

                    @if (!empty($book['synopsis']))
                        <div class="book-synopsis-card">
                            <h3>Deskripsi</h3>
                            @foreach ($book['synopsis'] as $paragraph)
                                @if (preg_match('/<[a-z][\s\S]*>/i', (string) $paragraph))
                                    <div class="book-rich-content">{!! $paragraph !!}</div>
                                @else
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($book['table_of_contents']) || !empty($book['table_of_contents_file']) || !empty($book['cover_back_url']))
                        <div class="book-synopsis-card">
                            @if (!empty($book['table_of_contents']) || !empty($book['table_of_contents_file']))
                                <h3>Daftar Isi</h3>
                                @if (!empty($book['table_of_contents']))
                                    @if (preg_match('/<[a-z][\s\S]*>/i', (string) $book['table_of_contents']))
                                        <div class="book-rich-content">{!! $book['table_of_contents'] !!}</div>
                                    @else
                                        <p style="white-space:pre-line;">{{ $book['table_of_contents'] }}</p>
                                    @endif
                                @endif
                                @if (!empty($book['table_of_contents_file']))
                                    <p><a href="{{ $book['table_of_contents_file'] }}" target="_blank" rel="noopener noreferrer" class="button button-outline">Unduh / Lihat Daftar Isi ↗</a></p>
                                @endif
                            @endif
                            @if (!empty($book['cover_back_url']))
                                <h3 style="margin-top:18px;">Cover Belakang</h3>
                                <img src="{{ $book['cover_back_url'] }}" alt="Cover Belakang {{ $book['title'] ?? '' }}" style="max-width:280px;width:100%;border-radius:12px;border:1px solid var(--line);" loading="lazy">
                            @endif
                        </div>
                    @endif

                    @if (($relatedBooks ?? collect())->isNotEmpty())
                        <div class="book-related-wrap">
                            <h3>Buku Lainnya</h3>
                            <div class="book-grid">
                                @foreach ($relatedBooks as $relBook)
                                    @php($relUrl = route('books.show', $relBook['slug'] ?? ''))
                                    <article class="book-card">
                                        <a href="{{ $relUrl }}" class="book-cover-wrap">
                                            <img src="{{ $relBook['cover_url'] ?? asset('images/journal-dummy.jpg') }}"
                                                alt="Sampul {{ $relBook['title'] ?? 'Buku' }}"
                                                class="book-cover-img"
                                                loading="lazy"
                                                onerror="this.onerror=null;this.src='{{ asset('images/journal-dummy.jpg') }}';">
                                        </a>
                                        <div class="book-body">
                                            @if (!empty($relBook['category']))
                                                <span class="book-cat-pill">{{ $relBook['category'] }}</span>
                                            @endif
                                            <h3 class="book-title">
                                                <a href="{{ $relUrl }}">{{ $relBook['title'] ?? '' }}</a>
                                            </h3>
                                            <div class="book-footer">
                                                <div class="book-price-row">
                                                    <span class="book-price-label">Harga</span>
                                                    <span class="book-price">{{ $relBook['price_formatted'] ?? ($relBook['price_raw'] ?? 'Hubungi Kami') }}</span>
                                                </div>
                                                <a href="{{ $relUrl }}" class="book-cta">Selengkapnya</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif
        @if ($showHomePage ?? true)
            <section class="team-section" id="pengelola">
                <div class="site-container">
                    <div class="team-heading">
                        <div>
                            <h2>Dewan Editor &amp; Reviewer</h2>
                            <p>Jajaran editor dan reviewer profesional yang menjaga standar kualitas publikasi ilmiah di
                                lingkungan {{ $settings->site_name }}.</p>
                        </div>
                        <div class="team-filters"><button class="chip selected" data-role="all">Semua
                                ({{ $members->count() }})</button><button class="chip" data-role="Editor">Editor
                                ({{ $members->where('role', 'Editor')->count() }})</button><button class="chip"
                                data-role="Reviewer">Reviewer
                                ({{ $members->where('role', 'Reviewer')->count() }})</button><button type="button"
                                class="button button-red manager-button" id="open-manager-form">Daftar</button></div>
                    </div>
                    @if (session('manager_success'))
                        <div class="manager-alert manager-alert-success" role="status">{{ session('manager_success') }}</div>
                    @endif
                    <div class="team-slider" id="team-slider">
                        <button type="button" class="team-slider-arrow team-slider-prev" id="team-prev"
                            aria-label="Slide sebelumnya" hidden>‹</button>
                        <div class="team-slider-track" id="team-track">
                            <div class="team-slide" id="team-grid">
                                @foreach ($members as $member)
                                    <article class="person-card {{ $member->role === 'Editor' ? 'is-editor' : '' }}"
                                        data-person-role="{{ $member->role }}">
                                        <div class="avatar">@if ($member->photo)<img class="avatar-photo"
                                            src="{{ Storage::disk('public')->url($member->photo) }}"
                                            alt="{{ $member->name }}"
                                        loading="lazy">@else<span>{{ $member->initials }}</span>
                                                <div class="avatar-shoulders"></div>@endif
                                        </div><span class="role-badge">{{ $member->role }}</span>
                                        <h3>{{ $member->name }}</h3>@if ($member->journals)
                                            <p class="person-journals"><svg class="icon">
                                                    <use href="#i-book" />
                                        </svg> {{ $member->journals }}</p>@endif
                                        @if ($member->sinta_url || $member->scopus_url || $member->orcid_url || $member->google_scholar_url || $member->others_url)
                                            <div class="person-links" aria-label="Profil akademik">@if ($member->sinta_url)<a
                                                href="{{ $member->sinta_url }}" target="_blank"
                                            rel="noopener noreferrer">SINTA</a>@endif @if ($member->scopus_url)<a
                                                        href="{{ $member->scopus_url }}" target="_blank"
                                                    rel="noopener noreferrer">Scopus</a>@endif @if ($member->orcid_url)<a
                                                        href="{{ $member->orcid_url }}" target="_blank"
                                                    rel="noopener noreferrer">ORCID</a>@endif @if ($member->google_scholar_url)<a
                                                        href="{{ $member->google_scholar_url }}" target="_blank"
                                                    rel="noopener noreferrer">Google Scholar</a>@endif @if ($member->others_url)<a
                                                        href="{{ $member->others_url }}" target="_blank"
                                        rel="noopener noreferrer">Others</a>@endif</div>@endif
                                    </article>
                                @endforeach
                            </div>
                        </div>
                        <button type="button" class="team-slider-arrow team-slider-next" id="team-next"
                            aria-label="Slide berikutnya" hidden>›</button>
                        <div class="team-slider-dots" id="team-dots" aria-label="Navigasi slide editor dan reviewer" hidden>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <x-partnership-section :partners="$partners ?? null" />
    </main>
    <footer id="kontak">
        <div class="site-container footer-grid">
            <div><x-portal-brand :settings="$settings" />
                <p>{{ $settings->footer_description }}</p><a href="#kontak"><svg class="icon red-icon">
                        <use href="#i-pin" />
                    </svg> {{ $settings->location }}</a><a href="mailto:{{ $settings->email }}"><svg
                        class="icon red-icon">
                        <use href="#i-mail" />
                    </svg> {{ $settings->email }}</a>
            </div>
            <div>
                <h3>Tautan Penting</h3>
                <div class="footer-links">@foreach ($links->get('footer_important', collect()) as $link)<a
                href="{{ $link->resolveNavigationUrl($isSubPage) }}">{{ $link->label }}</a>@endforeach
                </div>
            </div>
            <div>
                <h3>Navigasi Portal</h3>@foreach ($links->get('footer_navigation', collect()) as $link)<a
                href="{{ $link->resolveNavigationUrl($isSubPage) }}">{{ $link->label }}</a>@endforeach
            </div>
            <div>
                <p>{{ $settings->footer_note }}</p>
            </div>
        </div>
        <div class="copyright">© {{ date('Y') }} {{ $settings->site_name }}. Semua Hak Cipta Dilindungi.</div>
    </footer>
    <dialog id="detail-dialog"><button class="dialog-close" aria-label="Tutup detail">×</button>
        <h2 id="detail-title"></h2>
        <p id="detail-category"></p>
        <p id="detail-description"></p>
    </dialog>
    @if ($showHomePage ?? true)
    <dialog id="submission-dialog" class="manager-dialog submission-dialog" aria-labelledby="submission-dialog-title">
        <button type="button" class="dialog-close" id="close-submission-modal"
            aria-label="Tutup daftar jurnal kirim naskah">×</button>
        <div class="manager-dialog-header">
            <h2 id="submission-dialog-title">Pilih Jurnal untuk Kirim Naskah</h2>
            <p class="manager-dialog-subtitle">Pilih salah satu jurnal yang tersedia di bawah ini untuk langsung menuju
                halaman jurnal tujuan.</p>
        </div>
        <div class="submission-search-wrap">
            <label class="search-field">
                <svg class="icon">
                    <use href="#i-search" />
                </svg>
                <input id="submission-search" type="search"
                    placeholder="Cari jurnal berdasarkan nama, singkatan, ISSN, atau bidang..."
                    aria-label="Cari jurnal tujuan pengiriman naskah">
            </label>
        </div>
        <div class="submission-journal-list" id="submission-journal-list">
            @forelse ($formJournals as $submissionJournal)
            @php($submissionTargetUrl = $submissionJournal->submission_url ?: $submissionJournal->journal_url ?: $submissionJournal->ojs_url ?: $settings->submission_url)
            @if ($submissionTargetUrl)
                <a class="submission-journal-item" href="{{ $submissionTargetUrl }}" target="_blank"
                    rel="noopener noreferrer"
                    data-title="{{ $submissionJournal->title }} {{ $submissionJournal->code }} {{ $submissionJournal->issn }} {{ $submissionJournal->category?->name }}">
                    <div class="submission-journal-main">
                        <div class="submission-journal-meta">
                            <span class="submission-journal-code">{{ $submissionJournal->code }}</span>
                            @if ($submissionJournal->issn)
                                <span class="submission-journal-issn">ISSN {{ $submissionJournal->issn }}</span>
                            @endif
                            @if ($submissionJournal->category)
                                <span class="submission-journal-category">{{ $submissionJournal->category->name }}</span>
                            @endif
                        </div>
                        <strong class="submission-journal-title">{{ $submissionJournal->title }}</strong>
                    </div>
                    <span class="submission-journal-cta">Buka Jurnal ↗</span>
                </a>
            @else
                <button type="button" class="submission-journal-item"
                    data-notice="Alamat jurnal untuk {{ $submissionJournal->code }} belum tersedia."
                    data-title="{{ $submissionJournal->title }} {{ $submissionJournal->code }} {{ $submissionJournal->issn }} {{ $submissionJournal->category?->name }}">
                    <div class="submission-journal-main">
                        <div class="submission-journal-meta">
                            <span class="submission-journal-code">{{ $submissionJournal->code }}</span>
                            @if ($submissionJournal->issn)
                                <span class="submission-journal-issn">ISSN {{ $submissionJournal->issn }}</span>
                            @endif
                            @if ($submissionJournal->category)
                                <span class="submission-journal-category">{{ $submissionJournal->category->name }}</span>
                            @endif
                        </div>
                        <strong class="submission-journal-title">{{ $submissionJournal->title }}</strong>
                    </div>
                    <span class="submission-journal-cta">Buka Jurnal ↗</span>
                </button>
            @endif
            @empty
            <p class="submission-empty">Belum ada jurnal yang tersedia.</p>
            @endforelse
        </div>
        <p class="submission-empty" id="submission-empty" hidden>Tidak ada jurnal yang sesuai dengan pencarian Anda.</p>
        <div class="manager-form-actions">
            @if ($settings->submission_url)
                <a href="{{ $settings->submission_url }}" target="_blank" rel="noopener noreferrer"
                    class="button button-outline" id="submission-portal-link">Portal OJS Utama ↗</a>
            @endif
            <button type="button" class="button button-blue" id="cancel-submission-modal">Tutup</button>
        </div>
    </dialog>
    <dialog id="manager-dialog" class="manager-dialog"
        data-open-on-load="{{ $errors->managerApplication->any() ? 'true' : 'false' }}"
        aria-labelledby="manager-dialog-title">
        <button type="button" class="dialog-close" id="close-manager-form" aria-label="Tutup form pengelola">×</button>
        <div class="manager-dialog-header">
            <h2 id="manager-dialog-title">Form Pendaftaran Sebagai Manajer, Editor, dan/atau Reviewer</h2>
            <p class="manager-dialog-subtitle">Lengkapi data di bawah ini untuk mendaftar sebagai pengelola, editor,
                atau reviewer jurnal.</p>
        </div>
        @if ($errors->managerApplication->any())
            <div class="manager-alert manager-alert-error" role="alert">
                <strong>Mohon periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->managerApplication->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="manager-form" action="{{ route('manager-applications.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            <div class="manager-field">
                <label for="mf-full-name">Nama Lengkap dengan Gelar <span class="required-mark">*</span></label>
                <input id="mf-full-name" type="text" name="full_name" value="{{ old('full_name') }}" required
                    maxlength="255" placeholder="Contoh: Dr. I Wayan Contoh, S.Kom., M.Kom.">
                @error('full_name', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="mf-whatsapp">HP/ Whatsapp <span class="required-mark">*</span></label>
                    <input id="mf-whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" required
                        maxlength="50" placeholder="Contoh: 081234567890">
                    @error('whatsapp', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="mf-email">Email</label>
                    <input id="mf-email" type="email" name="email" value="{{ old('email') }}" maxlength="255"
                        placeholder="nama@institusi.ac.id">
                    @error('email', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="mf-affiliation">Afiliasi/Institusi</label>
                    <input id="mf-affiliation" type="text" name="affiliation" value="{{ old('affiliation') }}"
                        maxlength="255" placeholder="Nama universitas / lembaga">
                    @error('affiliation', 'managerApplication')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="mf-field-of-study">Bidang Ilmu</label>
                    <input id="mf-field-of-study" type="text" name="field_of_study" value="{{ old('field_of_study') }}"
                        maxlength="255" placeholder="Contoh: Ekonomi, Pariwisata, Informatika">
                    @error('field_of_study', 'managerApplication')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="manager-field">
                <label for="mf-address">Alamat</label>
                <textarea id="mf-address" name="address" rows="2" maxlength="1000"
                    placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                @error('address', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <fieldset class="manager-field">
                <legend>Memiliki Pengalaman sebagai Editor atau Reviewer</legend>
                <div class="choice-row">
                    <label class="choice-item"><input type="radio" name="has_editorial_experience" value="1"
                            @checked(old('has_editorial_experience') === '1')><span>Ya</span></label>
                    <label class="choice-item"><input type="radio" name="has_editorial_experience" value="0"
                            @checked(old('has_editorial_experience') === '0')><span>Tidak</span></label>
                </div>
                @error('has_editorial_experience', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </fieldset>
            <fieldset class="manager-field">
                <legend>Daftar Sebagai (boleh pilih lebih dari satu)</legend>
                <div class="choice-grid">
                    @foreach (\App\Models\JournalManagerApplication::ROLE_OPTIONS as $roleOption)
                        <label class="choice-item">
                            <input type="checkbox" name="roles[]" value="{{ $roleOption }}" @checked(in_array($roleOption, old('roles', []), true))>
                            <span>{{ $roleOption }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                @error('roles.*', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </fieldset>
            <fieldset class="manager-field">
                <legend>Daftar pada Jurnal (boleh pilih lebih dari satu)</legend>
                <div class="choice-list">
                    @forelse ($formJournals as $formJournal)
                        <label class="choice-item">
                            <input type="checkbox" name="journals[]" value="{{ $formJournal->id }}"
                                @checked(in_array((string) $formJournal->id, array_map('strval', old('journals', [])), true))>
                            <span>{{ $loop->iteration }}.
                                {{ \App\Models\JournalManagerApplication::formatJournalOption($formJournal) }}</span>
                        </label>
                    @empty
                        <p class="field-hint">Belum ada jurnal yang tersedia.</p>
                    @endforelse
                </div>
                @error('journals', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                @error('journals.*', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </fieldset>
            <div class="manager-field">
                <label for="mf-short-profile">Tuliskan Profil Singkat <span class="field-hint-inline">(contoh profil
                        singkat bisa dilihat di <a
                            href="{{ \App\Models\JournalManagerApplication::PROFILE_EXAMPLE_URL }}" target="_blank"
                            rel="noopener noreferrer">www.konsultan.denpasarinstitute.com</a>):</span></label>
                <textarea id="mf-short-profile" name="short_profile" rows="3" maxlength="5000"
                    placeholder="Tuliskan profil singkat Anda">{{ old('short_profile') }}</textarea>
                @error('short_profile', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-photo">Unggah Foto Setengah Badan untuk dimuat di web Jurnal Denpasar Institute (JPEG
                    Max. 9 MB)</label>
                <input id="mf-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                <small class="field-hint">Format gambar (JPEG/PNG/WEBP), maksimal 9 MB.</small>
                @error('photo', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-grid-2">
                <div class="manager-field">
                    <label for="mf-orcid">ORCID ID</label>
                    <input id="mf-orcid" type="text" name="orcid_id" value="{{ old('orcid_id') }}" maxlength="100"
                        placeholder="Contoh: 0000-0002-1825-0097">
                    @error('orcid_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="mf-sinta">SINTA ID</label>
                    <input id="mf-sinta" type="text" name="sinta_id" value="{{ old('sinta_id') }}" maxlength="100"
                        placeholder="Masukkan SINTA ID">
                    @error('sinta_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="mf-scopus">SCOPUS ID</label>
                    <input id="mf-scopus" type="text" name="scopus_id" value="{{ old('scopus_id') }}" maxlength="100"
                        placeholder="Masukkan SCOPUS ID">
                    @error('scopus_id', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="mf-scholar">Google Scholar ID</label>
                    <input id="mf-scholar" type="text" name="google_scholar_id" value="{{ old('google_scholar_id') }}"
                        maxlength="100" placeholder="Masukkan Google Scholar ID">
                    @error('google_scholar_id', 'managerApplication')<small
                    class="field-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <fieldset class="manager-field">
                <legend>Saya bersedia menjadi anggota tim editors dan/atau reviewers. Foto &amp; Profil singkat diri
                    saya boleh dicantumkan di website Denpasar Institute. <span class="required-mark">*</span></legend>
                <div class="choice-row">
                    <label class="choice-item"><input type="radio" name="willing_to_be_listed" value="1" required
                            @checked(old('willing_to_be_listed') === '1')><span>Ya</span></label>
                    <label class="choice-item"><input type="radio" name="willing_to_be_listed" value="0" required
                            @checked(old('willing_to_be_listed') === '0')><span>Tidak</span></label>
                </div>
                @error('willing_to_be_listed', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </fieldset>
            <div class="manager-field">
                <label for="mf-statement">Unggah Surat Pernyataan</label>
                <small class="field-hint">Template tersedia: <a
                        href="{{ \App\Models\JournalManagerApplication::STATEMENT_TEMPLATE_URL }}" target="_blank"
                        rel="noopener noreferrer">Unduh template surat pernyataan (Google Docs)</a></small>
                <input id="mf-statement" type="file" name="statement_letter" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <small class="field-hint">Maksimal 10 MB (PDF/DOC/DOCX/Gambar).</small>
                @error('statement_letter', 'managerApplication')<small
                class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-field">
                <label for="mf-cv">Unggah CV</label>
                <input id="mf-cv" type="file" name="cv" accept=".pdf,.doc,.docx">
                <small class="field-hint">Maksimal 10 MB (PDF/DOC/DOCX).</small>
                @error('cv', 'managerApplication')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            <div class="manager-form-actions">
                <button type="button" class="button button-outline" id="cancel-manager-form">Batal</button>
                <button type="submit" class="button button-blue">Daftar sebagai Pengelola</button>
            </div>
        </form>
    </dialog>
    @endif
    @if ($reputablePage ?? false)
        <dialog id="reputable-dialog" class="manager-dialog"
            data-open-on-load="{{ $errors->reputableJournal->any() ? 'true' : 'false' }}"
            aria-labelledby="reputable-dialog-title">
            <button type="button" class="dialog-close" id="close-reputable-form"
                aria-label="Tutup form reputable journal">×</button>
            <div class="manager-dialog-header">
                <h2 id="reputable-dialog-title">Form Reputable Journal</h2>
                <p class="manager-dialog-subtitle">Ajukan data jurnal bereputasi untuk ditinjau dan ditampilkan oleh admin
                    di portal.</p>
            </div>
            @if ($errors->reputableJournal->any())
                <div class="manager-alert manager-alert-error" role="alert">
                    <strong>Mohon periksa kembali isian berikut:</strong>
                    <ul>
                        @foreach ($errors->reputableJournal->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="manager-form" action="{{ route('reputable-journals.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="rj-title">Nama Jurnal <span class="required-mark">*</span></label>
                        <input id="rj-title" type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                            placeholder="Masukkan nama lengkap jurnal">
                        @error('title', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="rj-code">Singkatan Jurnal <span class="required-mark">*</span></label>
                        <input id="rj-code" type="text" name="code" value="{{ old('code') }}" required maxlength="255"
                            placeholder="Contoh: JPB">
                        @error('code', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="rj-issn">E-ISSN</label>
                        <input id="rj-issn" type="text" name="issn" value="{{ old('issn') }}" maxlength="255"
                            placeholder="Contoh: 2715-1234">
                        @error('issn', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="rj-publisher">Penerbit</label>
                        <input id="rj-publisher" type="text" name="publisher" value="{{ old('publisher') }}" maxlength="255"
                            placeholder="Nama penerbit jurnal">
                        @error('publisher', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-field">
                    <label for="rj-email">Email Resmi</label>
                    <input id="rj-email" type="email" name="official_email" value="{{ old('official_email') }}"
                        maxlength="255" placeholder="editorial@jurnal.ac.id">
                    @error('official_email', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <fieldset class="manager-field">
                    <legend>Link Pengindex</legend>
                    <div class="manager-grid-2">
                        <div class="manager-field">
                            <label for="rj-garuda">Garuda</label>
                            <input id="rj-garuda" type="url" name="indexing_links[garuda]"
                                value="{{ old('indexing_links.garuda') }}" maxlength="2048"
                                placeholder="https://garuda.kemdiktisaintek.go.id/...">
                            @error('indexing_links.garuda', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="rj-sinta">SINTA</label>
                            <input id="rj-sinta" type="url" name="indexing_links[sinta]"
                                value="{{ old('indexing_links.sinta') }}" maxlength="2048"
                                placeholder="https://sinta.kemdiktisaintek.go.id/...">
                            @error('indexing_links.sinta', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="rj-scopus">Scopus</label>
                            <input id="rj-scopus" type="url" name="indexing_links[scopus]"
                                value="{{ old('indexing_links.scopus') }}" maxlength="2048"
                                placeholder="https://www.scopus.com/...">
                            @error('indexing_links.scopus', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="rj-wos">Web of Science (WOS)</label>
                            <input id="rj-wos" type="url" name="indexing_links[wos]" value="{{ old('indexing_links.wos') }}"
                                maxlength="2048" placeholder="https://mjl.clarivate.com/...">
                            @error('indexing_links.wos', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="rj-copernicus">Copernicus</label>
                            <input id="rj-copernicus" type="url" name="indexing_links[copernicus]"
                                value="{{ old('indexing_links.copernicus') }}" maxlength="2048"
                                placeholder="https://journals.indexcopernicus.com/...">
                            @error('indexing_links.copernicus', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="rj-others">Others</label>
                            <input id="rj-others" type="url" name="indexing_links[others]"
                                value="{{ old('indexing_links.others') }}" maxlength="2048" placeholder="https://...">
                            @error('indexing_links.others', 'reputableJournal')<small
                            class="field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </fieldset>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="rj-journal-url">Link Jurnal (Button Link Jurnal)</label>
                        <input id="rj-journal-url" type="url" name="journal_url" value="{{ old('journal_url') }}"
                            maxlength="2048" placeholder="https://...">
                        @error('journal_url', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="rj-ojs-url">Link Current Jurnal (Button Current Jurnal)</label>
                        <input id="rj-ojs-url" type="url" name="ojs_url" value="{{ old('ojs_url') }}" maxlength="2048"
                            placeholder="https://ojs.../issue/current">
                        @error('ojs_url', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-field">
                    <label for="rj-cover">Unggah Cover Jurnal</label>
                    <input id="rj-cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp">
                    <small class="field-hint">Format gambar (JPEG/PNG/WEBP), maksimal 4 MB.</small>
                    @error('cover', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-field">
                    <label for="rj-description">Deskripsi Jurnal <span class="required-mark">*</span></label>
                    <textarea id="rj-description" name="description" rows="4" required maxlength="10000"
                        placeholder="Tuliskan deskripsi singkat mengenai ruang lingkup dan fokus jurnal">{{ old('description') }}</textarea>
                    @error('description', 'reputableJournal')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-form-actions">
                    <button type="button" class="button button-outline" id="cancel-reputable-form">Batal</button>
                    <button type="submit" class="button button-blue">Ajukan Jurnal</button>
                </div>
            </form>
        </dialog>
    @endif
    @if ($bookPage ?? false)
        <dialog id="book-dialog" class="manager-dialog"
            data-open-on-load="{{ $errors->bookSubmission->any() ? 'true' : 'false' }}"
            aria-labelledby="book-dialog-title">
            <button type="button" class="dialog-close" id="close-book-form" aria-label="Tutup form katalog">×</button>
            <div class="manager-dialog-header">
                <h2 id="book-dialog-title">Form Pengajuan Katalog Buku</h2>
                <p class="manager-dialog-subtitle">Lengkapi data karya di bawah ini untuk diajukan dan ditinjau oleh admin sebelum ditampilkan di katalog {{ $settings->site_name }}.</p>
            </div>
            @if ($errors->bookSubmission->any())
                <div class="manager-alert manager-alert-error" role="alert">
                    <strong>Mohon periksa kembali isian berikut:</strong>
                    <ul>
                        @foreach ($errors->bookSubmission->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="manager-form" action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-title">Judul Buku / Karya <span class="required-mark">*</span></label>
                        <input id="bk-title" type="text" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Masukkan judul lengkap buku atau karya">
                        @error('title', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="bk-category">Kategori Terbitan</label>
                        <select id="bk-category" name="category">
                            @foreach (['Buku Referensi', 'Buku Monograf', 'Buku Ajar', 'Buku Teks', 'Karya Fiksi', 'Prosiding', 'Buku Ilmiah'] as $catOpt)
                                <option value="{{ $catOpt }}" @selected(old('category', 'Buku Referensi') === $catOpt)>{{ $catOpt }}</option>
                            @endforeach
                        </select>
                        @error('category', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-field">
                    <label for="bk-proceeding-title">Judul Prosiding</label>
                    <input id="bk-proceeding-title" type="text" name="proceeding_title" value="{{ old('proceeding_title') }}" maxlength="255" placeholder="Opsional (isi jika merupakan prosiding)">
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-seminar-title">Judul Seminar / Konferensi</label>
                        <input id="bk-seminar-title" type="text" name="seminar_title" value="{{ old('seminar_title') }}" maxlength="255" placeholder="Judul seminar / konferensi (opsional)">
                    </div>
                    <div class="manager-field">
                        <label for="bk-seminar-abbr">Singkatan Seminar / Konferensi</label>
                        <input id="bk-seminar-abbr" type="text" name="seminar_abbr" value="{{ old('seminar_abbr') }}" maxlength="120" placeholder="Singkatan seminar / konferensi (opsional)">
                    </div>
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-editor">Editor</label>
                        <input id="bk-editor" type="text" name="editor" value="{{ old('editor') }}" maxlength="500" placeholder="Nama editor">
                    </div>
                    <div class="manager-field">
                        <label for="bk-authors">Penulis <span class="required-mark">*</span></label>
                        <input id="bk-authors" type="text" name="authors" value="{{ old('authors') }}" required maxlength="1000" placeholder="Nama lengkap penulis">
                        @error('authors', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-publisher">Penerbit</label>
                        <input id="bk-publisher" type="text" name="publisher" value="{{ old('publisher', $settings->site_name) }}" maxlength="255" placeholder="Nama penerbit">
                    </div>
                    <div class="manager-field">
                        <label for="bk-organizer">Lembaga Penyelenggara</label>
                        <input id="bk-organizer" type="text" name="organizer" value="{{ old('organizer') }}" maxlength="255" placeholder="Nama lembaga penyelenggara">
                    </div>
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-isbn">ISBN</label>
                        <input id="bk-isbn" type="text" name="isbn" value="{{ old('isbn') }}" maxlength="120" placeholder="Contoh: 978-623-...">
                    </div>
                    <div class="manager-field">
                        <label for="bk-issn">ISSN</label>
                        <input id="bk-issn" type="text" name="issn" value="{{ old('issn') }}" maxlength="120" placeholder="Contoh: 2715-...">
                    </div>
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-size">Ukuran</label>
                        <input id="bk-size" type="text" name="size" value="{{ old('size') }}" maxlength="120" placeholder="Contoh: 15,5 cm x 23 cm">
                    </div>
                    <div class="manager-field">
                        <label for="bk-pages">Jumlah Halaman</label>
                        <input id="bk-pages" type="text" name="pages" value="{{ old('pages') }}" maxlength="60" placeholder="Contoh: xii + 210 halaman">
                    </div>
                </div>
                <div class="manager-field">
                    <label for="bk-published-at">Bulan &amp; Tahun Terbit</label>
                    <input id="bk-published-at" type="text" name="published_at" value="{{ old('published_at') }}" maxlength="120" placeholder="Contoh: Desember 2026">
                </div>
                <div class="manager-field">
                    <label for="bk-description">Deskripsi <span class="required-mark">*</span></label>
                    <textarea id="bk-description" name="description" class="summernote-public" rows="4" required maxlength="20000" placeholder="Tuliskan deskripsi singkat mengenai isi buku atau karya">{{ old('description') }}</textarea>
                    @error('description', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-price">Harga <span class="required-mark">*</span></label>
                        <input id="bk-price" type="text" name="price" value="{{ old('price') }}" required maxlength="100" placeholder="Contoh: 115000 atau Gratis">
                        <small class="field-hint">Catatan : Tuliskan Gratis jika Karya ini disumbangkan</small>
                        @error('price', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="bk-discount-price">Harga Diskon</label>
                        <input id="bk-discount-price" type="text" name="discount_price" value="{{ old('discount_price') }}" maxlength="100" placeholder="Contoh: 95000">
                        <small class="field-hint">Catatan : Kosongkan jika Program ini tidak ada Diskon</small>
                    </div>
                </div>
                <fieldset class="manager-field">
                    <legend>Informasi Penjual / Penyedia</legend>
                    <div class="manager-grid-2">
                        <div class="manager-field">
                            <label for="bk-seller-name">Penjual/Penyedia <span class="required-mark">*</span></label>
                            <input id="bk-seller-name" type="text" name="seller_name" value="{{ old('seller_name') }}" required maxlength="255" placeholder="Nama lengkap penjual / penyedia">
                            @error('seller_name', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                        </div>
                        <div class="manager-field">
                            <label for="bk-seller-wa">No WA <span class="required-mark">*</span></label>
                            <input id="bk-seller-wa" type="text" name="seller_wa" value="{{ old('seller_wa') }}" required maxlength="60" placeholder="Contoh: 081234567890">
                            @error('seller_wa', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                    <div class="manager-field">
                        <label for="bk-seller-address">Alamat</label>
                        <textarea id="bk-seller-address" name="seller_address" rows="2" maxlength="1000" placeholder="Alamat lengkap">{{ old('seller_address') }}</textarea>
                    </div>
                    <div class="manager-grid-2">
                        <div class="manager-field">
                            <label for="bk-seller-ktp">No KTP</label>
                            <input id="bk-seller-ktp" type="text" name="seller_ktp" value="{{ old('seller_ktp') }}" maxlength="60" placeholder="Nomor induk kependudukan (NIK)">
                        </div>
                        <div class="manager-field">
                            <label for="bk-seller-bank">Nama Bank</label>
                            <input id="bk-seller-bank" type="text" name="seller_bank_name" value="{{ old('seller_bank_name') }}" maxlength="120" placeholder="Contoh: BCA / BRI / Mandiri / BPD Bali">
                        </div>
                    </div>
                    <div class="manager-field">
                        <label for="bk-seller-account">Nomer Rekening</label>
                        <input id="bk-seller-account" type="text" name="seller_bank_account" value="{{ old('seller_bank_account') }}" maxlength="120" placeholder="Nomor rekening bank">
                    </div>
                </fieldset>
                <div class="manager-grid-2">
                    <div class="manager-field">
                        <label for="bk-cover-front">Cover Depan</label>
                        <input id="bk-cover-front" type="file" name="cover_front" accept="image/jpeg,image/png,image/webp">
                        <small class="field-hint">note: ukuran gambar 350x500 pixel. (recommended)</small>
                        @error('cover_front', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="manager-field">
                        <label for="bk-cover-back">Cover Belakang</label>
                        <input id="bk-cover-back" type="file" name="cover_back" accept="image/jpeg,image/png,image/webp">
                        <small class="field-hint">note: ukuran gambar 350x500 pixel. (recommended)</small>
                        @error('cover_back', 'bookSubmission')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="manager-field">
                    <label for="bk-toc-file">Daftar Isi (Upload File PDF/DOC/Gambar)</label>
                    <input id="bk-toc-file" type="file" name="table_of_contents_file" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp">
                    <small class="field-hint">Opsional — atau tuliskan daftar isi langsung pada kolom di bawah ini.</small>
                </div>
                <div class="manager-field">
                    <label for="bk-toc-text">Daftar Isi (Teks)</label>
                    <textarea id="bk-toc-text" name="table_of_contents" class="summernote-public" rows="3" maxlength="20000" placeholder="Tuliskan ringkasan daftar isi (opsional)">{{ old('table_of_contents') }}</textarea>
                </div>
                <div class="manager-form-actions">
                    <button type="button" class="button button-outline" id="cancel-book-form">Batal</button>
                    <button type="submit" class="button button-blue">Kirim Pengajuan Katalog</button>
                </div>
            </form>
        </dialog>
    @endif
    <div id="toast" role="status" hidden></div>
    @if ($showHomePage ?? true)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const managerDialog = document.querySelector('#manager-dialog');
            document.querySelectorAll('[data-open-manager-form]').forEach((btn) => {
                btn.addEventListener('click', () => managerDialog?.showModal());
            });
            const syncQuickButtons = () => {
                const isEn = document.documentElement.lang === 'en';
                const editorCount = document.querySelectorAll('[data-person-role="Editor"]').length;
                const reviewerCount = document.querySelectorAll('[data-person-role="Reviewer"]').length;
                document.querySelectorAll('[data-quick-role="Editor"]').forEach((btn) => {
                    btn.textContent = `${isEn ? 'Editors' : 'Editor'} (${editorCount})`;
                });
                document.querySelectorAll('[data-quick-role="Reviewer"]').forEach((btn) => {
                    btn.textContent = `${isEn ? 'Reviewers' : 'Reviewer'} (${reviewerCount})`;
                });
                document.querySelectorAll('[data-open-manager-form]').forEach((btn) => {
                    btn.textContent = isEn ? 'Register' : 'Daftar';
                });
            };
            syncQuickButtons();
            new MutationObserver(syncQuickButtons).observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['lang'],
            });
        });
    </script>
    @endif
    @if ($bookPage ?? false)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.9.1/summernote-lite.min.js"></script>
    <style>
        .note-editor.note-frame { border-radius: 10px !important; border-color: var(--line, #dce9f5) !important; background: var(--surface, #fff) !important; }
        .note-editor .note-toolbar { background: var(--surface-soft, #edf6ff) !important; border-bottom: 1px solid var(--line, #dce9f5) !important; }
        .note-editor .note-editable { background: var(--surface, #fff) !important; color: var(--ink, #152b45) !important; font-family: 'Poppins', sans-serif !important; font-size: .9rem !important; }
        [data-theme="dark"] .note-editor .note-btn { background: var(--surface, #152436) !important; color: var(--ink, #e7f1fc) !important; border-color: var(--line, #293d52) !important; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const initPublicSummernote = () => {
                if (!window.jQuery || !window.jQuery.fn.summernote) return;
                window.jQuery('.summernote-public').each(function () {
                    const $el = window.jQuery(this);
                    if ($el.next('.note-editor').length) return;
                    $el.summernote({
                        height: 170,
                        placeholder: $el.attr('placeholder') || 'Tulis di sini...',
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['insert', ['link']],
                            ['view', ['codeview']]
                        ]
                    });
                });
            };

            const bookDialog = document.querySelector('#book-dialog');
            const openBookBtn = document.querySelector('#open-book-form');
            if (bookDialog) {
                openBookBtn?.addEventListener('click', () => { bookDialog.showModal(); initPublicSummernote(); });
                document.querySelector('#close-book-form')?.addEventListener('click', () => bookDialog.close());
                document.querySelector('#cancel-book-form')?.addEventListener('click', () => bookDialog.close());
                bookDialog.addEventListener('click', (e) => { if (e.target === bookDialog) bookDialog.close(); });
                if (bookDialog.dataset.openOnLoad === 'true') { bookDialog.showModal(); initPublicSummernote(); }
            }

            const grid = document.querySelector('#book-grid');
            if (!grid) return;

            const allCards = [...grid.querySelectorAll('.book-card')];
            const searchInput = document.querySelector('#book-search');
            const resultCount = document.querySelector('#book-result-count');
            const emptyState = document.querySelector('#book-empty');
            const paginationNav = document.querySelector('#book-pagination');
            const pageButtonsWrap = document.querySelector('#book-page-buttons');
            const prevBtn = document.querySelector('#book-prev-page');
            const nextBtn = document.querySelector('#book-next-page');

            let selectedCategory = 'all';
            let priceRange = 'all';
            let sortMode = 'default';
            let currentPage = 1;
            const perPage = 16;

            const scrollToCatalog = () => {
                const section = document.querySelector('#buku');
                if (!section) return;
                window.scrollTo({ top: section.getBoundingClientRect().top + window.scrollY - 24, behavior: 'smooth' });
            };

            const matchesPrice = (price) => {
                if (priceRange === 'all') return true;
                if (priceRange === 'under-80') return price > 0 && price < 80000;
                if (priceRange === '80-100') return price >= 80000 && price <= 100000;
                if (priceRange === 'over-100') return price > 100000;
                return true;
            };

            const getFiltered = () => {
                const q = (searchInput?.value || '').trim().toLocaleLowerCase('id');
                const matched = allCards.filter((card) => {
                    const title = card.dataset.bookTitle || '';
                    const cat = card.dataset.bookCategory || '';
                    const price = Number(card.dataset.bookPrice || 0);
                    return (selectedCategory === 'all' || cat === selectedCategory) && (!q || title.includes(q)) && matchesPrice(price);
                });
                matched.sort((a, b) => {
                    if (sortMode === 'price-asc') return (Number(a.dataset.bookPrice) || 999999999) - (Number(b.dataset.bookPrice) || 999999999);
                    if (sortMode === 'price-desc') return Number(b.dataset.bookPrice || 0) - Number(a.dataset.bookPrice || 0);
                    if (sortMode === 'title-asc') return (a.dataset.bookTitle || '').localeCompare(b.dataset.bookTitle || '', 'id');
                    return Number(a.dataset.bookIndex || 0) - Number(b.dataset.bookIndex || 0);
                });
                return matched;
            };

            const renderPagination = (totalPages) => {
                if (!paginationNav || !pageButtonsWrap) return;
                paginationNav.hidden = totalPages <= 1;
                pageButtonsWrap.replaceChildren();
                for (let p = 1; p <= totalPages; p++) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = String(p);
                    if (p === currentPage) { btn.classList.add('current'); btn.setAttribute('aria-current', 'page'); }
                    btn.addEventListener('click', () => { currentPage = p; render(); scrollToCatalog(); });
                    pageButtonsWrap.appendChild(btn);
                }
                if (prevBtn) prevBtn.disabled = currentPage <= 1;
                if (nextBtn) nextBtn.disabled = currentPage >= totalPages;
            };

            const applyBookLang = () => {
                const isEn = document.documentElement.lang === 'en';
                const setText = (sel, idText, enText) => { const el = document.querySelector(sel); if (el) el.textContent = isEn ? enText : idText; };
                setText('#book-page-title', 'Katalog Buku', 'Book Catalog');
                setText('#book-page-subtitle', 'Koleksi buku referensi, buku ajar, dan monograf ilmiah terbitan {{ $settings->site_name }}.', 'Collection of academic reference books, textbooks, and scholarly monographs published by {{ $settings->site_name }}.');
                setText('#book-category-filter-label', 'Kategori:', 'Category:');
                setText('[data-book-category="all"]', 'Semua Kategori', 'All Categories');
                setText('#book-price-filter-label', 'Rentang Harga:', 'Price Range:');
                setText('#book-sort-label', 'Urutkan:', 'Sort By:');
                setText('[data-book-price="all"]', 'Semua Harga', 'All Prices');
                setText('[data-book-sort="default"]', 'Terbaru', 'Latest');
                setText('[data-book-sort="price-asc"]', 'Harga Terendah', 'Lowest Price');
                setText('[data-book-sort="price-desc"]', 'Harga Tertinggi', 'Highest Price');
                setText('[data-book-sort="title-asc"]', 'Judul A–Z', 'Title A–Z');
                setText('#book-empty-text', 'Tidak ada buku yang sesuai dengan pencarian atau filter Anda.', 'No books match your search or filter.');
                setText('#empty-reset-books', 'Tampilkan semua buku', 'Show all books');
                setText('#book-prev-page', '‹ Sebelum', '‹ Previous');
                setText('#book-next-page', 'Lanjut ›', 'Next ›');
                if (searchInput) searchInput.placeholder = isEn ? 'Search books by title, author, or ISBN...' : 'Cari buku berdasarkan judul, penulis, atau ISBN...';
                document.querySelectorAll('[data-book-i18n="price"]').forEach((el) => { el.textContent = isEn ? 'Price' : 'Harga'; });
                document.querySelectorAll('[data-book-i18n="cta"]').forEach((el) => { el.textContent = isEn ? 'Read More' : 'Selengkapnya'; });
            };

            const render = () => {
                const filtered = getFiltered();
                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                currentPage = Math.min(currentPage, totalPages);
                allCards.forEach((card) => { card.hidden = true; });
                const start = (currentPage - 1) * perPage;
                const frag = document.createDocumentFragment();
                filtered.slice(start, start + perPage).forEach((card) => { card.hidden = false; frag.appendChild(card); });
                grid.appendChild(frag);
                const isEn = document.documentElement.lang === 'en';
                const from = total ? start + 1 : 0;
                const to = Math.min(start + perPage, total);
                if (resultCount) resultCount.textContent = isEn ? `Showing ${from}–${to} of ${total} books.` : `Menampilkan ${from}–${to} dari ${total} buku.`;
                if (emptyState) emptyState.hidden = total > 0;
                renderPagination(totalPages);
            };

            searchInput?.addEventListener('input', () => { currentPage = 1; render(); });
            document.querySelectorAll('[data-book-category]').forEach((btn) => { btn.addEventListener('click', () => { selectedCategory = btn.dataset.bookCategory; currentPage = 1; document.querySelectorAll('[data-book-category]').forEach((b) => b.classList.toggle('selected', b === btn)); render(); }); });
            document.querySelectorAll('[data-book-price]').forEach((btn) => { btn.addEventListener('click', () => { priceRange = btn.dataset.bookPrice; currentPage = 1; document.querySelectorAll('[data-book-price]').forEach((b) => b.classList.toggle('selected', b === btn)); render(); }); });
            document.querySelectorAll('[data-book-sort]').forEach((btn) => { btn.addEventListener('click', () => { sortMode = btn.dataset.bookSort; currentPage = 1; document.querySelectorAll('[data-book-sort]').forEach((b) => b.classList.toggle('selected', b === btn)); render(); }); });
            const resetAll = () => {
                if (searchInput) searchInput.value = '';
                selectedCategory = 'all'; priceRange = 'all'; sortMode = 'default'; currentPage = 1;
                document.querySelectorAll('[data-book-category]').forEach((b) => b.classList.toggle('selected', b.dataset.bookCategory === 'all'));
                document.querySelectorAll('[data-book-price]').forEach((b) => b.classList.toggle('selected', b.dataset.bookPrice === 'all'));
                document.querySelectorAll('[data-book-sort]').forEach((b) => b.classList.toggle('selected', b.dataset.bookSort === 'default'));
                render();
            };
            document.querySelector('#reset-book-filters')?.addEventListener('click', resetAll);
            document.querySelector('#empty-reset-books')?.addEventListener('click', resetAll);
            prevBtn?.addEventListener('click', () => { if (currentPage > 1) { currentPage--; render(); scrollToCatalog(); } });
            nextBtn?.addEventListener('click', () => { currentPage++; render(); scrollToCatalog(); });

            applyBookLang();
            render();
            new MutationObserver(() => { applyBookLang(); render(); }).observe(document.documentElement, { attributes: true, attributeFilter: ['lang'] });
        });
    </script>
    @endif
</body>

</html>