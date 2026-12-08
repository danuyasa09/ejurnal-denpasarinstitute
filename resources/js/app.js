const cards = [...document.querySelectorAll('.journal-card')];
const heroBackgrounds = [...document.querySelectorAll('.hero-background')];
if (heroBackgrounds.length === 2 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const currentBackground = heroBackgrounds[0];
    const nextBackground = heroBackgrounds[1];
    const backgroundImages = JSON.parse(document.querySelector('.hero').dataset.backgroundImages);
    const variations = backgroundImages.flatMap((image) => [
        { image, position: 'center 55%', size: 'cover', filter: 'none' },
        { image, position: '62% 44%', size: '112% auto', filter: 'saturate(1.12) brightness(1.04)' },
        { image, position: '38% 60%', size: '118% auto', filter: 'saturate(.9) contrast(1.08)' },
        { image, position: 'center 35%', size: 'cover', filter: 'hue-rotate(7deg) saturate(1.08)' },
    ]);
    let variationIndex = 0;
    let isShowingNext = false;
    let backgroundTimer;
    const showNextBackground = () => {
        variationIndex = (variationIndex + 1) % variations.length;
        const variation = variations[variationIndex];
        const incoming = isShowingNext ? currentBackground : nextBackground;
        const outgoing = isShowingNext ? nextBackground : currentBackground;
        incoming.style.backgroundImage = `url("${variation.image}")`;
        incoming.style.backgroundPosition = variation.position;
        incoming.style.backgroundSize = variation.size;
        incoming.style.filter = variation.filter;
        incoming.classList.remove('is-dimmed');
        incoming.classList.add('is-active');
        outgoing.classList.remove('is-active');
        requestAnimationFrame(() => requestAnimationFrame(() => {
            outgoing.classList.add('is-dimmed');
            incoming.classList.remove('is-dimmed');
            isShowingNext = !isShowingNext;
        }));
    };
    const startBackgroundRotation = () => {
        clearInterval(backgroundTimer);
        if (!document.hidden) backgroundTimer = setInterval(showNextBackground, 6000);
    };
    document.addEventListener('visibilitychange', startBackgroundRotation);
    startBackgroundRotation();
}
const search = document.querySelector('#journal-search');
let category = 'Semua Bidang';
let page = 1;
const pageSize = 9;

function matchesCount() {
    const query = search.value.trim().toLocaleLowerCase('id');
    return cards.filter((card) => (category === 'Semua Bidang' || card.dataset.category === category)
        && card.dataset.title.toLocaleLowerCase('id').includes(query)).length;
}

function keepCatalogInView() {
    const catalog = document.querySelector('#jurnal');
    const top = catalog.getBoundingClientRect().top + window.scrollY - 24;
    window.scrollTo({ top, behavior: 'smooth' });
}

function renderCatalog() {
    const query = search.value.trim().toLocaleLowerCase('id');
    const matches = cards.filter((card) => (category === 'Semua Bidang' || card.dataset.category === category)
        && card.dataset.title.toLocaleLowerCase('id').includes(query));
    const pageCount = Math.max(1, Math.ceil(matches.length / pageSize));
    page = Math.min(page, pageCount);
    cards.forEach((card) => { card.hidden = true; });
    matches.slice((page - 1) * pageSize, page * pageSize).forEach((card) => { card.hidden = false; });
    const isEnglish = document.documentElement.lang === 'en';
    const start = matches.length ? (page - 1) * pageSize + 1 : 0;
    const end = Math.min(page * pageSize, matches.length);
    document.querySelector('#result-count').textContent = isEnglish
        ? `Showing ${start}–${end} of ${matches.length} journals.`
        : `Menampilkan ${start}–${end} dari ${matches.length} jurnal.`;
    const allCategoriesButton = document.querySelector('[data-category="Semua Bidang"]');
    if (allCategoriesButton) allCategoriesButton.textContent = isEnglish ? 'All Fields' : 'Semua Bidang';
    document.querySelectorAll('[data-reputable-filter]').forEach((button) => {
        const label = button.dataset.reputableFilter === 'all'
            ? (isEnglish ? 'All Fields' : 'Semua Bidang')
            : isEnglish ? translateCategory(button.dataset.reputableFilter) : button.dataset.reputableFilter;
        button.textContent = label;
    });
    document.querySelector('#previous-page').textContent = isEnglish ? '‹ Previous' : '‹ Sebelum';
    document.querySelector('#next-page').textContent = isEnglish ? 'Next ›' : 'Lanjut ›';
    document.querySelectorAll('.team-filters [data-role]').forEach((button) => {
        const count = button.dataset.role === 'all'
            ? document.querySelectorAll('.person-card').length
            : document.querySelectorAll(`[data-person-role="${button.dataset.role}"]`).length;
        const roleLabel = isEnglish
            ? (button.dataset.role === 'all' ? 'All' : button.dataset.role === 'Editor' ? 'Editors' : 'Reviewers')
            : (button.dataset.role === 'all' ? 'Semua' : button.dataset.role);
        button.textContent = `♙ ${roleLabel} (${count})`;
    });
    document.querySelector('#empty-state').textContent = isEnglish
        ? 'No journals match. Try another keyword or category.'
        : 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.';
    document.querySelectorAll('.journal-actions .outline-button').forEach((button) => { button.textContent = isEnglish ? 'Details' : 'Selengkapnya'; });
    document.querySelectorAll('.journal-actions .solid-button, .reputable-actions .reputable-visit').forEach((button) => {
        button.textContent = isEnglish ? 'Visit' : 'Kunjungi';
    });
    document.querySelectorAll('.reputable-publisher').forEach((element) => {
        element.dataset.publisher ??= element.textContent.split(': ').slice(1).join(': ');
        element.textContent = `${isEnglish ? 'Publisher' : 'Penerbit'}: ${element.dataset.publisher === 'Belum tersedia' && isEnglish ? 'Not available' : element.dataset.publisher}`;
    });
    document.querySelectorAll('.reputable-issn').forEach((element) => {
        element.dataset.issn ??= element.textContent.replace(/^E-ISSN:\s*/, '');
        element.textContent = `E-ISSN: ${element.dataset.issn === 'Belum tersedia' && isEnglish ? 'Not available' : element.dataset.issn}`;
    });
    document.querySelectorAll('.reputable-card').forEach((card) => {
        const description = card.querySelector('.reputable-description');
        if (description) {
            description.dataset.sourceText ??= description.textContent;
            description.textContent = description.dataset.sourceText;
        }
    });
    document.querySelectorAll('.reputable-actions .reputable-more').forEach((button) => { button.textContent = isEnglish ? 'More details' : 'Selengkapnya'; });
    document.querySelectorAll('.reputable-actions .reputable-visit').forEach((button) => { button.textContent = isEnglish ? 'Visit' : 'Kunjungi'; });
    document.querySelectorAll('.journal-actions .outline-button').forEach((button) => { button.textContent = isEnglish ? 'Details' : 'Selengkapnya'; });
    translateFooterLinks(isEnglish ? 'en' : 'id');
    document.querySelector('#empty-state').hidden = matches.length > 0;
    document.querySelectorAll('[data-page]').forEach((button) => {
        button.hidden = Number(button.dataset.page) > pageCount;
        button.classList.toggle('current', Number(button.dataset.page) === page);
        if (Number(button.dataset.page) === page) {
            button.setAttribute('aria-current', 'page');
        } else {
            button.removeAttribute('aria-current');
        }
    });
    document.querySelector('#previous-page').disabled = page === 1;
    document.querySelector('#next-page').disabled = page === pageCount;
}

if (search) {
search.addEventListener('input', () => { page = 1; renderCatalog(); });
document.querySelectorAll('[data-category].chip').forEach((button) => {
    button.addEventListener('click', () => {
        category = button.dataset.category;
        page = 1;
        document.querySelectorAll('[data-category].chip').forEach((chip) => {
            chip.classList.toggle('selected', chip === button);
            chip.setAttribute('aria-pressed', String(chip === button));
        });
        renderCatalog();
    });
});
document.querySelector('#reset-filters').addEventListener('click', () => {
    search.value = '';
    document.querySelector('[data-category="Semua Bidang"]').click();
});
document.querySelectorAll('[data-page]').forEach((button) => button.addEventListener('click', () => {
    page = Number(button.dataset.page);
    renderCatalog();
    keepCatalogInView();
}));
document.querySelector('#previous-page').addEventListener('click', () => {
    page--;
    renderCatalog();
    keepCatalogInView();
});
document.querySelector('#next-page').addEventListener('click', () => {
    page++;
    renderCatalog();
    keepCatalogInView();
});
}
let reputableCategory = 'all';
const reputableSearch = document.querySelector('#reputable-search');
function renderReputableCatalog() {
    const query = reputableSearch.value.trim().toLocaleLowerCase('id');
    const matchingCards = [...document.querySelectorAll('.reputable-card')].filter((card) =>
        (reputableCategory === 'all' || card.dataset.reputableCategory === reputableCategory)
        && card.dataset.reputableTitle.toLocaleLowerCase('id').includes(query));
    document.querySelectorAll('.reputable-card').forEach((card) => { card.hidden = !matchingCards.includes(card); });
    const isEnglish = document.documentElement.lang === 'en';
    document.querySelectorAll('[data-reputable-filter]').forEach((button) => {
        const sourceCategory = button.dataset.reputableFilter;
        button.textContent = sourceCategory === 'all'
            ? (isEnglish ? 'All Fields' : 'Semua Bidang')
            : (isEnglish ? translateCategory(sourceCategory) : sourceCategory);
    });
    const count = matchingCards.length;
    const resultCount = document.querySelector('#reputable-result-count');
    if (resultCount) resultCount.textContent = isEnglish ? `${count} journals found.` : `${count} jurnal ditemukan.`;
    const emptyState = document.querySelector('#reputable-empty');
    if (emptyState) {
        emptyState.hidden = count > 0;
        emptyState.textContent = isEnglish ? 'No reputable journals match this filter.' : 'Tidak ada jurnal bereputasi yang sesuai filter.';
    }
}
if (reputableSearch) {
    reputableSearch.addEventListener('input', renderReputableCatalog);
    document.querySelectorAll('[data-reputable-filter]').forEach((button) => button.addEventListener('click', () => {
        reputableCategory = button.dataset.reputableFilter;
        document.querySelectorAll('[data-reputable-filter]').forEach((filter) => filter.classList.toggle('selected', filter === button));
        renderReputableCatalog();
    }));
    document.querySelector('#reset-reputable-filters').addEventListener('click', () => {
        reputableSearch.value = '';
        document.querySelector('[data-reputable-filter="all"]').click();
    });
    renderReputableCatalog();
}
document.querySelectorAll('[data-role]').forEach((button) => button.addEventListener('click', () => {
    document.querySelectorAll('[data-role]').forEach((chip) => {
        chip.classList.toggle('selected', chip === button);
        chip.setAttribute('aria-pressed', String(chip === button));
    });
    document.querySelectorAll('[data-person-role]').forEach((card) => {
        card.hidden = button.dataset.role !== 'all' && card.dataset.personRole !== button.dataset.role;
    });
}));
const dialog = document.querySelector('#detail-dialog');
document.querySelectorAll('[data-detail-title]').forEach((button) => button.addEventListener('click', () => {
    document.querySelector('#detail-title').textContent = button.dataset.detailTitle;
    document.querySelector('#detail-category').textContent = button.dataset.detailCategoryDisplay || button.dataset.detailCategory;
    document.querySelector('#detail-description').textContent = button.dataset.detailDescription;
    dialog.showModal();
}));
dialog.querySelector('.dialog-close').addEventListener('click', () => dialog.close());
dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
function setupFormModal(dialogSelector, openSelector, closeSelectors) {
    const modal = document.querySelector(dialogSelector);
    const trigger = document.querySelector(openSelector);
    if (!modal || !trigger) {
        return;
    }
    trigger.addEventListener('click', () => modal.showModal());
    closeSelectors.forEach((selector) => {
        document.querySelector(selector)?.addEventListener('click', () => modal.close());
    });
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });
    if (modal.dataset.openOnLoad === 'true') {
        modal.showModal();
    }
}
setupFormModal('#manager-dialog', '#open-manager-form', ['#close-manager-form', '#cancel-manager-form']);
setupFormModal('#reputable-dialog', '#open-reputable-form', ['#close-reputable-form', '#cancel-reputable-form']);
let toastTimer;
document.querySelectorAll('[data-notice]').forEach((button) => button.addEventListener('click', () => {
    const toast = document.querySelector('#toast');
    toast.textContent = button.dataset.notice;
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.hidden = true; }, 5000);
}));
document.querySelector('.mobile-toggle').addEventListener('click', (event) => {
    const open = document.querySelector('.main-nav').classList.toggle('open');
    event.currentTarget.setAttribute('aria-expanded', String(open));
});
document.querySelectorAll('.main-nav a').forEach((link) => link.addEventListener('click', () => {
    document.querySelector('.main-nav').classList.remove('open');
    document.querySelector('.mobile-toggle').setAttribute('aria-expanded', 'false');
}));
const languageMenu = document.querySelector('.language-menu');
const languageTrigger = document.querySelector('.language-trigger');
const languageFlag = document.querySelector('.language-flag');
const languageCurrent = document.querySelector('.language-current');
let selectedLanguage = 'id';
function translateCategory(categoryName) {
    const categories = {
        'Ekonomi & Bisnis': 'Economics & Business',
        'Ilmu Hukum': 'Law',
        'Sosial & Politik': 'Social Sciences & Politics',
        'Kedokteran & Kesehatan': 'Medicine & Health',
        'Teknik & Sains': 'Engineering & Science',
        Pariwisata: 'Tourism',
        'Bahasa dan Sastra': 'Language & Literature',
        Pendidikan: 'Education',
        'Lain-lain': 'Other',
    };
    return categories[categoryName] || categoryName;
}
function translateNotice(notice) {
    if (notice.includes('pengiriman naskah')) return 'The manuscript submission link is not available yet.';
    if (notice.includes('belum tersedia')) return 'This link is not available yet.';
    if (notice.includes('belum ditambahkan')) return 'This journal link has not been added yet.';
    if (notice.includes('Formulir pendaftaran pengelola')) return 'The manager registration form is not available yet.';
    if (notice.includes('Alamat OJS')) return 'The OJS link for this journal has not been added yet.';
    return notice;
}
const footerTranslations = {
    'Denpasar Institute': 'Denpasar Institute',
    'Daftar Jurnal': 'Journal Directory',
    'Tentang Kami': 'About Us',
    Konsultan: 'Consulting',
    'Bursa SDM': 'Career Center',
    'GRCS Club': 'GRCS Club',
    Event: 'Events',
    'Kontak Kami': 'Contact Us',
    Beranda: 'Home',
    'Portal Anggota': 'Member Portal',
    'Croshiding': 'Proceedings',
    'Reputable Journal': 'Reputable Journal',
    Manajemen: 'Management',
    'Jelajahi Jurnal': 'Explore Journals',
    'Cari Jurnal': 'Find a Journal',
};
function translateFooterLinks(language) {
    document.querySelectorAll('.footer-grid a:not(.brand)').forEach((link) => {
        link.dataset.originalLabel ??= link.textContent.trim();
        link.textContent = language === 'en' ? (footerTranslations[link.dataset.originalLabel] || link.dataset.originalLabel) : link.dataset.originalLabel;
    });
}
const languageLabels = {
    id: {
        '.topbar > .site-container > div:last-child > a': 'Portal Anggota',
        '.main-nav a[href="#beranda"]': 'Beranda',
        '.main-nav a[href="#jurnal"]': 'Jurnal',
        '.main-nav a[href="#croshiding"]': 'Croshiding',
        '.main-nav a[href="#book-chapter"]': 'Book Chapter',
        '.main-nav a[href="#reputable-journal"]': 'Reputable Journal',
        '.main-nav a[href="#pengelola"]': 'Manajemen',
        '.search-jump': 'Cari Jurnal',
        '.hero-label': 'PORTAL AKADEMIK',
        '.hero-copy h1': 'E-Journal Denpasar Institute',
        '.hero-copy p': 'Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute',
        '.hero-copy small': 'Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.',
        '.hero-copy .button-white': 'Jelajahi Jurnal',
        '.hero-copy .button-accent': 'Kirim Naskah',
        '.catalog .section-heading .section-label': 'KATALOG PUBLIKASI',
        '.catalog .section-heading h2': 'Jelajahi Jurnal',
        '.catalog .section-heading p': 'Temukan publikasi ilmiah sesuai bidang minat Anda.',
        '.reputable-section .section-label': 'PUBLIKASI TERINDEKS',
        '.reputable-section .section-heading h2': 'Reputable Journal',
        '.reputable-section .section-heading p': 'Jelajahi jurnal bereputasi nasional dan internasional.',
        '.reputable-filters [data-reputable-filter="all"]': 'Semua Bidang',
        '.reputable-filters [data-reputable-filter="Pariwisata"]': 'Pariwisata',
        '.reputable-filters [data-reputable-filter="Bahasa dan Sastra"]': 'Bahasa dan Sastra',
        '.reputable-filters [data-reputable-filter="Pendidikan"]': 'Pendidikan',
        '#reputable-empty': 'Belum ada jurnal bereputasi yang sesuai filter.',
        '.search-field input': 'Cari jurnal berdasarkan judul, singkatan, atau ISSN...',
        '.category-row > strong': 'Kategori:',
        '[data-category="Semua Bidang"]': 'Semua Bidang',
        '#reset-filters': 'Reset Filter',
        '#empty-state': 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.',
        '#previous-page': '‹ Sebelum',
        '#next-page': 'Lanjut ›',
        '.team-section .section-label': 'JURNAL MANAJEMEN',
        '.team-heading h2': 'Dewan Editor & Reviewer',
        '.team-heading p': `Jajaran Editor dan Reviewer profesional yang menjaga standar kualitas publikasi ilmiah di lingkungan ${document.querySelector('.brand strong')?.textContent || 'Denpasar Institute'}.`,
        '.team-filters [data-role="all"]': `♙ Semua (${document.querySelectorAll('.person-card').length})`,
        '.team-filters [data-role="Editor"]': `♙ Editor (${document.querySelectorAll('.person-card.is-editor').length})`,
        '.team-filters [data-role="Reviewer"]': `♙ Reviewer (${document.querySelectorAll('.person-card:not(.is-editor)').length})`,
        '#open-manager-form': '▣ FORM PENGELOLA',
        '#open-reputable-form': '▣ AJUKAN JURNAL',
        '#croshiding h2': 'Croshiding',
        '#book-chapter h2': 'Book Chapter',
        '.footer-grid > div:nth-child(2) h3': 'Tautan Penting',
        '.footer-grid > div:nth-child(3) h3': 'Navigasi Portal',
        '.footer-grid > div:first-child > p': 'Portal jurnal ilmiah resmi yang dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute.',
        '.footer-grid > div:last-child > p': 'Dikelola secara profesional untuk memajukan publikasi penelitian dan diseminasi ilmu pengetahuan.',
        '.copyright': `© ${new Date().getFullYear()} Denpasar Institute. Semua Hak Cipta Dilindungi.`,
        '#detail-dialog .section-label': 'PROFIL JURNAL',
        '.dialog-close': '×',
        '#manager-dialog .manager-dialog-header .section-label': 'JURNAL MANAJEMEN',
        '#manager-dialog-title': 'Form Pengelola Jurnal',
        '#manager-dialog .manager-dialog-subtitle': 'Lengkapi data di bawah ini untuk mendaftar sebagai pengelola, editor, atau reviewer jurnal.',
        '#manager-dialog .manager-alert-error strong': 'Mohon periksa kembali isian berikut:',
        '#manager-dialog label[for="mf-full-name"]': 'Nama Lengkap dengan Gelar',
        '#manager-dialog #mf-full-name': 'Contoh: Dr. I Wayan Contoh, S.Kom., M.Kom.',
        '#manager-dialog #mf-whatsapp': 'Contoh: 081234567890',
        '#manager-dialog #mf-email': 'nama@institusi.ac.id',
        '#manager-dialog #mf-affiliation': 'Nama universitas / lembaga',
        '#manager-dialog #mf-field-of-study': 'Contoh: Ekonomi, Pariwisata, Informatika',
        '#manager-dialog #mf-address': 'Alamat lengkap',
        '#manager-dialog #mf-short-profile': 'Tuliskan profil singkat Anda',
        '#manager-dialog #mf-orcid': 'Contoh: 0000-0002-1825-0097',
        '#manager-dialog #mf-sinta': 'Masukkan SINTA ID',
        '#manager-dialog #mf-scopus': 'Masukkan SCOPUS ID',
        '#manager-dialog #mf-scholar': 'Masukkan Google Scholar ID',
        '#reputable-dialog #rj-title': 'Masukkan nama lengkap jurnal',
        '#reputable-dialog #rj-code': 'Contoh: JPB',
        '#reputable-dialog #rj-issn': 'Contoh: 2715-1234',
        '#reputable-dialog #rj-publisher': 'Nama penerbit jurnal',
        '#reputable-dialog #rj-email': 'editorial@jurnal.ac.id',
        '#reputable-dialog #rj-description': 'Tuliskan deskripsi singkat mengenai ruang lingkup dan fokus jurnal',
        '#manager-dialog label[for="mf-whatsapp"]': 'HP / WhatsApp',
        '#manager-dialog label[for="mf-email"]': 'Email',
        '#manager-dialog label[for="mf-affiliation"]': 'Afiliasi / Institusi',
        '#manager-dialog label[for="mf-field-of-study"]': 'Bidang Ilmu',
        '#manager-dialog label[for="mf-address"]': 'Alamat',
        '#manager-dialog fieldset:nth-of-type(1) legend': 'Memiliki pengalaman sebagai editor atau reviewer',
        '#manager-dialog fieldset:nth-of-type(2) legend': 'Daftar sebagai (boleh pilih lebih dari satu)',
        '#manager-dialog fieldset:nth-of-type(3) legend': 'Daftar pada jurnal (boleh pilih lebih dari satu)',
        '#manager-dialog label[for="mf-short-profile"]': 'Tuliskan profil singkat',
        '#manager-dialog label[for="mf-photo"]': 'Unggah foto setengah badan untuk ditampilkan di situs jurnal Denpasar Institute (JPEG maks. 9 MB)',
        '#manager-dialog #mf-photo + .field-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 9 MB.',
        '#manager-dialog fieldset:nth-of-type(4) legend': 'Saya bersedia menjadi anggota tim editor dan/atau reviewer. Foto dan profil singkat saya boleh dicantumkan di situs Denpasar Institute.',
        '#manager-dialog label[for="mf-statement"]': 'Unggah surat pernyataan',
        '#manager-dialog .manager-form-actions #cancel-manager-form': 'Batal',
        '#manager-dialog .manager-form-actions button[type="submit"]': 'Kirim Pendaftaran',
        '#reputable-dialog .manager-dialog-header .section-label': 'PUBLIKASI TERINDEKS',
        '#reputable-dialog-title': 'Form Reputable Journal',
        '#reputable-dialog .manager-dialog-subtitle': 'Ajukan data jurnal bereputasi untuk ditinjau dan ditampilkan oleh admin di portal.',
        '#reputable-dialog .manager-alert-error strong': 'Mohon periksa kembali isian berikut:',
        '#reputable-dialog label[for="rj-title"]': 'Nama Jurnal',
        '#reputable-dialog label[for="rj-code"]': 'Singkatan Jurnal',
        '#reputable-dialog label[for="rj-issn"]': 'E-ISSN',
        '#reputable-dialog label[for="rj-publisher"]': 'Penerbit',
        '#reputable-dialog label[for="rj-email"]': 'Email Resmi',
        '#reputable-dialog fieldset legend': 'Tautan pengindeks',
        '#reputable-dialog label[for="rj-journal-url"]': 'Link jurnal (tombol Selengkapnya)',
        '#reputable-dialog label[for="rj-ojs-url"]': 'Link current journal (tombol Kunjungi)',
        '#reputable-dialog label[for="rj-cover"]': 'Unggah cover jurnal',
        '#reputable-dialog #rj-cover + .field-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 4 MB.',
        '#reputable-dialog label[for="rj-description"]': 'Deskripsi jurnal',
        '#reputable-dialog .manager-form-actions #cancel-reputable-form': 'Batal',
        '#reputable-dialog .manager-form-actions button[type="submit"]': 'Kirim Pengajuan',
        '#manager-dialog .manager-dialog-header .section-label': 'JURNAL MANAJEMEN',
        '#manager-dialog-title': 'Form Pengelola Jurnal',
        '#manager-dialog .manager-dialog-subtitle': 'Lengkapi data di bawah ini untuk mendaftar sebagai pengelola, editor, atau reviewer jurnal.',
        '#manager-dialog .manager-alert-error strong': 'Mohon periksa kembali isian berikut:',
        'label[for="mf-full-name"]': 'Nama Lengkap dengan Gelar',
        'label[for="mf-whatsapp"]': 'HP/ Whatsapp',
        'label[for="mf-email"]': 'E-MAIL',
        'label[for="mf-affiliation"]': 'Afiliasi/Institusi',
        'label[for="mf-field-of-study"]': 'Bidang Ilmu',
        'label[for="mf-address"]': 'Alamat',
        '#manager-dialog fieldset:nth-of-type(1) legend': 'Memiliki Pengalaman sebagai Editor atau Reviewer',
        '#manager-dialog fieldset:nth-of-type(2) legend': 'Daftar Sebagai (boleh pilih lebih dari satu)',
        '#manager-dialog fieldset:nth-of-type(3) legend': 'Daftar pada Jurnal (boleh pilih lebih dari satu)',
        'label[for="mf-short-profile"]': 'Tuliskan Profil Singkat',
        'label[for="mf-photo"]': 'Unggah Foto Setengah Badan untuk dimuat di web Jurnal Denpasar Institute (JPEG Max. 9 MB)',
        '#manager-dialog #mf-photo + .field-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 9 MB.',
        '#manager-dialog fieldset:nth-of-type(4) legend': 'Saya bersedia menjadi anggota tim editors dan/atau reviewers. Foto & Profil singkat diri saya boleh dicantumkan di website Denpasar Institute.',
        'label[for="mf-statement"]': 'Unggah Surat Pernyataan',
        'label[for="mf-cv"]': 'Unggah CV',
        '#cancel-manager-form': 'Batal',
        '#manager-dialog button[type="submit"]': 'Kirim Pendaftaran',
        '#reputable-dialog .manager-dialog-header .section-label': 'PUBLIKASI TERINDEKS',
        '#reputable-dialog-title': 'Form Reputable Journal',
        '#reputable-dialog .manager-dialog-subtitle': 'Ajukan data jurnal bereputasi untuk ditinjau dan ditampilkan oleh admin di portal.',
        '#reputable-dialog .manager-alert-error strong': 'Mohon periksa kembali isian berikut:',
        '#rj-title-label': 'Nama Jurnal',
        '#rj-code-label': 'Singkatan Jurnal',
        '#rj-issn-label': 'E-ISSN',
        '#rj-publisher-label': 'Penerbit',
        '#rj-email-label': 'Email Resmi',
        '#rj-indexing-legend': 'Link Pengindex',
        '#rj-scopus-label': 'Scopus',
        '#rj-sinta-label': 'SINTA',
        '#rj-wos-label': 'Web of Science (WOS)',
        '#rj-scholar-label': 'Google Scholar',
        '#rj-garuda-label': 'Garuda',
        '#rj-journal-url-label': 'Link Jurnal (Button Selengkapnya)',
        '#rj-ojs-url-label': 'Link Current Jurnal (Button Kunjungi)',
        '#rj-cover-label': 'Unggah Cover Jurnal',
        '#rj-cover-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 4 MB.',
        '#rj-description-label': 'Deskripsi Jurnal',
        '#cancel-reputable-form': 'Batal',
        '#reputable-dialog button[type="submit"]': 'Kirim Pengajuan',
    },
    en: {
        '.topbar > .site-container > div:last-child > a': 'Member Portal',
        '.main-nav a[href="#beranda"]': 'Home',
        '.main-nav a[href="#jurnal"]': 'Journals',
        '.main-nav a[href="#croshiding"]': 'Proceedings',
        '.main-nav a[href="#book-chapter"]': 'Book Chapter',
        '.main-nav a[href="#reputable-journal"]': 'Reputable Journal',
        '.main-nav a[href="#pengelola"]': 'Management',
        '.search-jump': 'Find a Journal',
        '.hero-label': 'ACADEMIC PORTAL',
        '.hero-copy h1': 'E-Journal Denpasar Institute',
        '.hero-copy p': 'Official Denpasar Institute Scholarly Journal & Academic Publication Portal',
        '.hero-copy small': 'Managed by academics, researchers, and students across Indonesia.',
        '.hero-copy .button-white': 'Explore Journals',
        '.hero-copy .button-accent': 'Submit a Manuscript',
        '.section-heading .section-label': 'PUBLICATION CATALOG',
        '.catalog .section-heading h2': 'Explore Journals',
        '.catalog .section-heading p': 'Discover scholarly publications in your field of interest.',
        '.reputable-section .section-label': 'INDEXED PUBLICATIONS',
        '.reputable-section .section-heading h2': 'Reputable Journals',
        '.reputable-section .section-heading p': 'Explore nationally and internationally reputable journals.',
        '.reputable-filters [data-reputable-filter="all"]': 'All Fields',
        '.reputable-filters [data-reputable-filter="Pariwisata"]': 'Tourism',
        '.reputable-filters [data-reputable-filter="Bahasa dan Sastra"]': 'Language & Literature',
        '.reputable-filters [data-reputable-filter="Pendidikan"]': 'Education',
        '#reputable-empty': 'No reputable journals match this filter yet.',
        '.search-field input': 'Search journals by title, abbreviation, or ISSN...',
        '.category-row > strong': 'Category:',
        '[data-category="Semua Bidang"]': 'All Fields',
        '#reset-filters': 'Reset Filters',
        '#empty-state': 'No journals match. Try another keyword or category.',
        '#previous-page': '‹ Previous',
        '#next-page': 'Next ›',
        '.team-section .section-label': 'JOURNAL MANAGEMENT',
        '.team-heading h2': 'Editorial Board & Reviewers',
        '.team-heading p': `Our professional editors and reviewers uphold scholarly publishing standards at ${document.querySelector('.brand strong')?.textContent || 'Denpasar Institute'}.`,
        '.team-filters [data-role="all"]': `♙ All (${document.querySelectorAll('.person-card').length})`,
        '.team-filters [data-role="Editor"]': `♙ Editors (${document.querySelectorAll('.person-card.is-editor').length})`,
        '.team-filters [data-role="Reviewer"]': `♙ Reviewers (${document.querySelectorAll('.person-card:not(.is-editor)').length})`,
        '#open-manager-form': '▣ MANAGER FORM',
        '#open-reputable-form': '▣ SUBMIT A JOURNAL',
        '#croshiding h2': 'Proceedings',
        '#book-chapter h2': 'Book Chapters',
        '.footer-grid > div:nth-child(2) h3': 'Useful Links',
        '.footer-grid > div:nth-child(3) h3': 'Portal Navigation',
        '.footer-grid > div:first-child > p': 'The official scholarly journal portal managed by the Denpasar Institute Research and Human Resources Development Agency.',
        '.footer-grid > div:last-child > p': 'Professionally managed to advance research publication and knowledge dissemination.',
        '.copyright': `© ${new Date().getFullYear()} Denpasar Institute. All Rights Reserved.`,
        '#detail-dialog .section-label': 'JOURNAL PROFILE',
        '.dialog-close': '×',
        '#manager-dialog .manager-dialog-header .section-label': 'JOURNAL MANAGEMENT',
        '#manager-dialog-title': 'Journal Manager Application',
        '#manager-dialog .manager-dialog-subtitle': 'Complete the information below to apply as a journal manager, editor, or reviewer.',
        '#manager-dialog .manager-alert-error strong': 'Please review the following fields:',
        '#manager-dialog label[for="mf-full-name"]': 'Full Name and Academic Title',
        '#manager-dialog #mf-full-name': 'Example: Dr. I Wayan Example, B.Comp., M.Comp.',
        '#manager-dialog #mf-whatsapp': 'Example: +6281234567890',
        '#manager-dialog #mf-email': 'name@institution.ac.id',
        '#manager-dialog #mf-affiliation': 'University / institution name',
        '#manager-dialog #mf-field-of-study': 'Example: Economics, Tourism, Informatics',
        '#manager-dialog #mf-address': 'Full address',
        '#manager-dialog #mf-short-profile': 'Write a short profile about yourself',
        '#manager-dialog #mf-orcid': 'Example: 0000-0002-1825-0097',
        '#manager-dialog #mf-sinta': 'Enter SINTA ID',
        '#manager-dialog #mf-scopus': 'Enter SCOPUS ID',
        '#manager-dialog #mf-scholar': 'Enter Google Scholar ID',
        '#reputable-dialog #rj-title': 'Enter the full journal name',
        '#reputable-dialog #rj-code': 'Example: JPB',
        '#reputable-dialog #rj-issn': 'Example: 2715-1234',
        '#reputable-dialog #rj-publisher': 'Journal publisher name',
        '#reputable-dialog #rj-email': 'editorial@journal.org',
        '#reputable-dialog #rj-description': 'Briefly describe the journal scope and focus',
        '#manager-dialog label[for="mf-whatsapp"]': 'Phone / WhatsApp',
        '#manager-dialog label[for="mf-email"]': 'Email',
        '#manager-dialog label[for="mf-affiliation"]': 'Affiliation / Institution',
        '#manager-dialog label[for="mf-field-of-study"]': 'Field of Study',
        '#manager-dialog label[for="mf-address"]': 'Address',
        '#manager-dialog fieldset:nth-of-type(1) legend': 'Do you have experience as an editor or reviewer?',
        '#manager-dialog fieldset:nth-of-type(2) legend': 'Apply as (select all that apply)',
        '#manager-dialog fieldset:nth-of-type(3) legend': 'Apply to journals (select all that apply)',
        '#manager-dialog label[for="mf-short-profile"]': 'Write a Short Profile',
        '#manager-dialog label[for="mf-photo"]': 'Upload a half-body photo for the Denpasar Institute journal website (JPEG, max. 9 MB)',
        '#manager-dialog #mf-photo + .field-hint': 'Image formats (JPEG/PNG/WEBP), up to 9 MB.',
        '#manager-dialog fieldset:nth-of-type(4) legend': 'I agree to join the editorial and/or reviewer team. My photo and short profile may be published on the Denpasar Institute website.',
        '#manager-dialog label[for="mf-statement"]': 'Upload Statement Letter',
        '#manager-dialog .manager-form-actions #cancel-manager-form': 'Cancel',
        '#manager-dialog .manager-form-actions button[type="submit"]': 'Submit Application',
        '#reputable-dialog .manager-dialog-header .section-label': 'INDEXED PUBLICATIONS',
        '#reputable-dialog-title': 'Reputable Journal Form',
        '#reputable-dialog .manager-dialog-subtitle': 'Submit a reputable journal for review and publication on the portal.',
        '#reputable-dialog .manager-alert-error strong': 'Please review the following fields:',
        '#reputable-dialog label[for="rj-title"]': 'Journal Name',
        '#reputable-dialog label[for="rj-code"]': 'Journal Abbreviation',
        '#reputable-dialog label[for="rj-issn"]': 'E-ISSN',
        '#reputable-dialog label[for="rj-publisher"]': 'Publisher',
        '#reputable-dialog label[for="rj-email"]': 'Official Email',
        '#reputable-dialog fieldset legend': 'Indexing Links',
        '#reputable-dialog label[for="rj-journal-url"]': 'Journal link (More Details button)',
        '#reputable-dialog label[for="rj-ojs-url"]': 'Current journal link (Visit button)',
        '#reputable-dialog label[for="rj-cover"]': 'Upload Journal Cover',
        '#reputable-dialog #rj-cover + .field-hint': 'Image formats (JPEG/PNG/WEBP), up to 4 MB.',
        '#reputable-dialog label[for="rj-description"]': 'Journal Description',
        '#reputable-dialog .manager-form-actions #cancel-reputable-form': 'Cancel',
        '#reputable-dialog .manager-form-actions button[type="submit"]': 'Submit Journal',
    },
};
function applyLanguage(language) {
    const translations = languageLabels[language];
    selectedLanguage = language;
    languageCurrent.textContent = language === 'id' ? 'Indonesia' : 'English';
    languageFlag.className = `language-flag ${language === 'id' ? 'flag-id' : 'flag-gb'}`;
    document.documentElement.lang = language;
    const heroNote = document.querySelector('.hero-copy small');
    if (heroNote) {
        heroNote.textContent = language === 'en'
            ? 'Managed by academics, researchers, and students across Indonesia.'
            : 'Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.';
    }
    document.querySelectorAll('.language-option').forEach((option) => {
        const selected = option.dataset.language === language;
        option.classList.toggle('selected', selected);
        option.setAttribute('aria-selected', String(selected));
    });
    Object.entries(translations).forEach(([selector, translation]) => {
        const element = document.querySelector(selector);
        if (!element) return;
        if (element.matches('input, textarea')) {
            element.dataset.originalPlaceholder ??= element.placeholder;
            element.placeholder = translation;
            element.setAttribute('aria-label', translation);
        } else if (element.matches('label, legend, p, h1, h2, h3, span, strong, button, a')) {
            let label = element.querySelector(':scope > .translation-label');
            if (!label) {
                label = document.createElement('span');
                label.className = 'translation-label';
                const textNode = [...element.childNodes].find((node) => node.nodeType === Node.TEXT_NODE && node.textContent.trim());
                if (textNode) {
                    element.insertBefore(label, textNode);
                    label.textContent = textNode.textContent.trim();
                    textNode.remove();
                } else {
                    element.append(label);
                }
            }
            label.textContent = translation;
        }
    });
    document.querySelectorAll('.category-buttons [data-category]').forEach((button) => {
        if (button.dataset.category === 'Semua Bidang') return;
        button.textContent = language === 'en' ? translateCategory(button.dataset.category) : button.dataset.category;
    });
    document.querySelectorAll('#manager-dialog .choice-item > span').forEach((element) => {
        const source = element.dataset.sourceText ??= element.textContent.trim();
        element.textContent = language === 'en' ? (source === 'Ya' ? 'Yes' : source === 'Tidak' ? 'No' : source) : source;
    });
    document.querySelectorAll('#manager-dialog .choice-grid .choice-item span').forEach((element) => {
        const source = element.dataset.sourceText ??= element.textContent.trim();
        element.textContent = language === 'en' ? (source === 'Editor' ? 'Editor' : source === 'Reviewer' ? 'Reviewer' : source) : source;
    });
    document.querySelectorAll('.reputable-category').forEach((element) => {
        const card = element.closest('.reputable-card');
        const sourceCategory = card?.dataset.reputableCategory || element.textContent;
        element.textContent = language === 'en' ? translateCategory(sourceCategory) : sourceCategory;
    });
    document.querySelectorAll('.journal-meta small').forEach((element) => {
        if (element.textContent === 'OJS Portal') element.textContent = language === 'en' ? 'OJS Portal' : 'OJS Portal';
    });
    document.querySelectorAll('.reputable-publisher').forEach((element) => {
        element.dataset.publisher ??= element.textContent.split(': ').slice(1).join(': ');
        element.textContent = `${language === 'en' ? 'Publisher' : 'Penerbit'}: ${element.dataset.publisher}`;
    });
    document.querySelectorAll('[data-notice]').forEach((button) => {
        button.dataset.noticeId ??= button.dataset.notice;
        button.dataset.notice = language === 'en' ? translateNotice(button.dataset.noticeId) : button.dataset.noticeId;
    });
    document.querySelectorAll('[data-detail-title]').forEach((button) => {
        button.dataset.detailCategoryDisplay = language === 'en' ? translateCategory(button.dataset.detailCategory) : button.dataset.detailCategory;
    });
    if (search) renderCatalog();
    if (reputableSearch) renderReputableCatalog();
}
const savedLanguage = localStorage.getItem('portal-language') === 'en' ? 'en' : 'id';
applyLanguage(savedLanguage);
languageTrigger.setAttribute('aria-expanded', 'false');
languageTrigger.addEventListener('click', () => {
    const isOpen = languageMenu.classList.toggle('open');
    languageTrigger.setAttribute('aria-expanded', String(isOpen));
});
document.querySelectorAll('.language-option').forEach((option) => option.addEventListener('click', () => {
    const language = option.dataset.language;
    localStorage.setItem('portal-language', language);
    applyLanguage(language);
    languageMenu.classList.remove('open');
    languageTrigger.setAttribute('aria-expanded', 'false');
}));
document.addEventListener('click', (event) => {
    if (!languageMenu.contains(event.target)) {
        languageMenu.classList.remove('open');
        languageTrigger.setAttribute('aria-expanded', 'false');
    }
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        languageMenu.classList.remove('open');
        languageTrigger.setAttribute('aria-expanded', 'false');
    }
});
const themeToggle = document.querySelector('.theme-toggle');
const savedTheme = localStorage.getItem('portal-theme');
if (savedTheme === 'dark') {
    document.documentElement.dataset.theme = 'dark';
    themeToggle.querySelector('.theme-icon').textContent = '☀';
    themeToggle.setAttribute('aria-label', 'Aktifkan mode terang');
}
themeToggle.addEventListener('click', () => {
    const isDark = document.documentElement.dataset.theme !== 'dark';
    document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
    localStorage.setItem('portal-theme', isDark ? 'dark' : 'light');
    themeToggle.querySelector('.theme-icon').textContent = isDark ? '☀' : '☾';
    themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
});
if (search) renderCatalog();
if (reputableSearch) renderReputableCatalog();
