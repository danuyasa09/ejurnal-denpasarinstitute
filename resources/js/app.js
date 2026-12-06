const cards = [...document.querySelectorAll('.journal-card')];
const search = document.querySelector('#journal-search');
let category = 'Semua Bidang';
let page = 1;
const pageSize = 9;

function matchesCount() {
    const query = search.value.trim().toLocaleLowerCase('id');
    return cards.filter((card) => (category === 'Semua Bidang' || card.dataset.category === category)
        && card.dataset.title.toLocaleLowerCase('id').includes(query)).length;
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
    document.querySelector('#result-count').textContent = isEnglish
        ? (matches.length ? `Showing ${(page - 1) * pageSize + 1}–${Math.min(page * pageSize, matches.length)} of ${matches.length} journals.` : 'Showing 0 journals.')
        : (matches.length ? `Menampilkan ${(page - 1) * pageSize + 1}–${Math.min(page * pageSize, matches.length)} dari ${matches.length} jurnal.` : 'Menampilkan 0 jurnal.');
    document.querySelector('#empty-state').textContent = isEnglish
        ? 'No journals match. Try another keyword or category.'
        : 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.';
    document.querySelectorAll('.journal-actions .outline-button').forEach((button) => { button.textContent = isEnglish ? 'Details' : 'Selengkapnya'; });
    document.querySelectorAll('.journal-actions .solid-button').forEach((button) => { if (button.matches('a')) button.textContent = isEnglish ? 'Visit' : 'Kunjungi'; });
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
}));
document.querySelector('#previous-page').addEventListener('click', () => { page--; renderCatalog(); });
document.querySelector('#next-page').addEventListener('click', () => { page++; renderCatalog(); });
document.querySelectorAll('[data-reputable-filter]').forEach((button) => button.addEventListener('click', () => {
    const selectedCategory = button.dataset.reputableFilter;
    document.querySelectorAll('[data-reputable-filter]').forEach((filter) => filter.classList.toggle('selected', filter === button));
    let visibleCount = 0;
    document.querySelectorAll('.reputable-card').forEach((card) => {
        const isVisible = selectedCategory === 'all' || card.dataset.reputableCategory === selectedCategory;
        card.hidden = !isVisible;
        visibleCount += Number(isVisible);
    });
    document.querySelector('#reputable-empty').hidden = visibleCount > 0;
}));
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
    document.querySelector('#detail-category').textContent = button.dataset.detailCategory;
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
const languageLabels = {
    id: {
        '.search-jump': 'Cari Jurnal',
        '.hero-label': 'PORTAL AKADEMIK',
        '.hero-copy .button-white': 'Jelajahi Jurnal',
        '.hero-copy .button-accent': 'Kirim Naskah',
        '.featured-heading > span:first-child': '✦  JURNAL UNGGULAN',
        '.featured-actions .button-outline': 'Jelajahi',
        '.featured-actions .button-blue': 'Kunjungi ↗',
        '.search-field input': 'Cari jurnal berdasarkan judul, singkatan, atau ISSN...',
        '.category-row > strong': 'Kategori:',
        '[data-category="Semua Bidang"]': 'Semua Bidang',
        '#reset-filters': 'Reset Filter',
        '#empty-state': 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.',
        '#previous-page': '‹ Sebelum',
        '#next-page': 'Lanjut ›',
        '.team-heading h2': 'Dewan Editor & Reviewer',
        '.team-heading p': `Jajaran Editor dan Reviewer profesional yang menjaga standar kualitas publikasi ilmiah di lingkungan ${document.querySelector('.brand strong')?.textContent || 'Denpasar Institute'}.`,
        '.team-filters [data-role="all"]': `♙ Semua (${document.querySelectorAll('.person-card').length})`,
        '.team-filters [data-role="Editor"]': `♙ Editor (${document.querySelectorAll('.person-card.is-editor').length})`,
        '.team-filters [data-role="Reviewer"]': `♙ Reviewer (${document.querySelectorAll('.person-card:not(.is-editor)').length})`,
        '.footer-grid > div:nth-child(2) h3': 'Tautan Penting',
        '.footer-grid > div:nth-child(3) h3': 'Navigasi Portal',
        '#detail-dialog .section-label': 'PROFIL JURNAL',
    },
    en: {
        '.search-jump': 'Find a Journal',
        '.main-nav a[href="#jurnal"]': 'Journals',
        '.main-nav a[href="#croshiding"]': 'Proceedings',
        '.main-nav a[href="#book-chapter"]': 'Book Chapter',
        '.main-nav a[href="#reputable-journal"]': 'Reputable Journal',
        '.main-nav a[href="#pengelola"]': 'Management',
        '.reputable-section .section-heading h2': 'Reputable Journal',
        '.reputable-section .section-heading p': 'Explore nationally and internationally reputable journals.',
        '.reputable-filters [data-reputable-filter="all"]': 'All Fields',
        '.reputable-empty': 'No reputable journals match this filter.',
        '.hero-label': 'ACADEMIC PORTAL',
        '.hero-copy .button-white': 'Explore Journals',
        '.hero-copy .button-accent': 'Submit a Manuscript',
        '.featured-heading > span:first-child': '✦  FEATURED JOURNAL',
        '.featured-actions .button-outline': 'Explore',
        '.featured-actions .button-blue': 'Visit ↗',
        '.search-field input': 'Search journals by title, abbreviation, or ISSN...',
        '.category-row > strong': 'Category:',
        '[data-category="Semua Bidang"]': 'All Categories',
        '#reset-filters': 'Reset Filters',
        '#empty-state': 'No journals match. Try another keyword or category.',
        '#previous-page': '‹ Previous',
        '#next-page': 'Next ›',
        '.team-heading h2': 'Editorial Board & Reviewers',
        '.team-filters [data-role="all"]': `♙ All (${document.querySelectorAll('.person-card').length})`,
        '.team-filters [data-role="Editor"]': `♙ Editors (${document.querySelectorAll('.person-card.is-editor').length})`,
        '.team-filters [data-role="Reviewer"]': `♙ Reviewers (${document.querySelectorAll('.person-card:not(.is-editor)').length})`,
        '.footer-grid > div:nth-child(2) h3': 'Useful Links',
        '.footer-grid > div:nth-child(3) h3': 'Portal Navigation',
        '#detail-dialog .section-label': 'JOURNAL PROFILE',
    },
};
function applyLanguage(language) {
    const translations = languageLabels[language];
    selectedLanguage = language;
    languageCurrent.textContent = language === 'id' ? 'Indonesia' : 'English';
    languageFlag.className = `language-flag ${language === 'id' ? 'flag-id' : 'flag-gb'}`;
    document.documentElement.lang = language;
    document.querySelectorAll('.language-option').forEach((option) => {
        const selected = option.dataset.language === language;
        option.classList.toggle('selected', selected);
        option.setAttribute('aria-selected', String(selected));
    });
    Object.entries(translations).forEach(([selector, translation]) => {
        const element = document.querySelector(selector);
        if (!element) return;
        if (element.matches('input')) {
            element.placeholder = translation;
            element.setAttribute('aria-label', translation);
        } else {
            if (!element.dataset.originalLabel) {
                element.dataset.originalLabel = element.textContent.trim();
            }
            element.textContent = language === 'id' ? element.dataset.originalLabel : translation;
        }
    });
    const count = matchesCount();
    document.querySelector('#result-count').textContent = language === 'id'
        ? `Menampilkan 1–${Math.min(pageSize, count)} dari ${count} jurnal.`
        : `Showing 1–${Math.min(pageSize, count)} of ${count} journals.`;
    document.querySelector('.hero-copy .button-accent')?.setAttribute('data-notice', language === 'id' ? 'Tautan pengiriman naskah belum tersedia.' : 'The manuscript submission link is not available yet.');
    renderCatalog();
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
renderCatalog();
