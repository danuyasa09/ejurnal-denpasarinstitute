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
</head>

@php($isSubPage = ($reputablePage ?? false) || ($proceedingPage ?? false))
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
                        <a href="{{ $link->resolveNavigationUrl($isSubPage) }}" @class(['active' => (($reputablePage ?? false) && $link->isReputableLink()) || (($proceedingPage ?? false) && $link->isProceedingLink())])@if (str_starts_with($link->url, 'http')) target="_blank" rel="noopener noreferrer"@endif>{{ $link->label }}</a>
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
                    href="{{ ($reputablePage ?? false) ? '#reputable-search' : (($proceedingPage ?? false) ? '#proceeding-search' : '#jurnal') }}">{{ ($proceedingPage ?? false) ? 'Cari Prosiding' : 'Cari Jurnal' }} <svg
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
                <div class="filter-actions"><button id="reset-filters" class="chip filter-button"><svg class="icon">
                            <use href="#i-filter" />
                        </svg> Reset Filter</button></div>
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
    <div id="toast" role="status" hidden></div>
</body>

</html>