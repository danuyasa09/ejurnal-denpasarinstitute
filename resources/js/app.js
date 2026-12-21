const journalGrid = document.querySelector('#journal-grid');
const cards = journalGrid ? [...journalGrid.querySelectorAll('.journal-card')] : [];
const heroBackgrounds = [...document.querySelectorAll('.hero-background')];
const heroSection = document.querySelector('.hero');
const backgroundImages = heroSection ? JSON.parse(heroSection.dataset.backgroundImages || '[]') : [];
if (heroBackgrounds.length === 2 && backgroundImages.length > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const currentBackground = heroBackgrounds[0];
    const nextBackground = heroBackgrounds[1];
    const presets = [
        { position: 'center 55%', size: 'cover', filter: 'none' },
        { position: '62% 44%', size: '112% auto', filter: 'saturate(1.12) brightness(1.04)' },
        { position: '38% 60%', size: '118% auto', filter: 'saturate(.9) contrast(1.08)' },
        { position: 'center 35%', size: 'cover', filter: 'hue-rotate(7deg) saturate(1.08)' },
    ];
    const variations = backgroundImages.length === 1
        ? presets.map((preset) => ({ image: backgroundImages[0], ...preset }))
        : Array.from({ length: backgroundImages.length * presets.length }, (_, index) => ({
            image: backgroundImages[index % backgroundImages.length],
            ...presets[Math.floor(index / backgroundImages.length) % presets.length],
        }));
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
let catalogIndexer = 'all';
let page = 1;
const pageSize = 9;

function keepCatalogInView() {
    const catalog = document.querySelector('#jurnal');
    const top = catalog.getBoundingClientRect().top + window.scrollY - 24;
    window.scrollTo({ top, behavior: 'smooth' });
}

function getCatalogMatches() {
    const query = search.value.trim().toLocaleLowerCase('id');

    return cards.filter((card) => {
        const indexers = (card.dataset.indexers || '').split(/\s+/).filter(Boolean);
        return (category === 'Semua Bidang' || card.dataset.category === category)
            && (catalogIndexer === 'all' || indexers.includes(catalogIndexer))
            && card.dataset.title.toLocaleLowerCase('id').includes(query);
    });
}

let pendingSwapTimer = null;

function setCardContentOpacity(card, opacityValue, transitionValue = '') {
    [...card.children].forEach((child) => {
        child.style.transition = transitionValue;
        child.style.opacity = opacityValue;
    });
}

function renderCatalog() {
    if (pendingSwapTimer) {
        clearTimeout(pendingSwapTimer);
        pendingSwapTimer = null;
    }
    cards.forEach((card) => setCardContentOpacity(card, ''));
    const matches = getCatalogMatches();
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
    const allCatalogIndexersButton = document.querySelector('[data-catalog-indexer="all"]');
    if (allCatalogIndexersButton) allCatalogIndexersButton.textContent = isEnglish ? 'All Indexers' : 'Semua Pengindex';
    document.querySelector('#previous-page').textContent = isEnglish ? '‹ Previous' : '‹ Sebelum';
    document.querySelector('#next-page').textContent = isEnglish ? 'Next ›' : 'Lanjut ›';
    updateTeamFilterLabels(isEnglish);
    const emptyStateText = document.querySelector('#empty-state-text');
    if (emptyStateText) {
        emptyStateText.textContent = isEnglish
            ? 'No journals match your search or category.'
            : 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.';
    }
    document.querySelectorAll('#journal-grid .journal-actions .outline-button').forEach((button) => { button.textContent = isEnglish ? 'Journal Link' : 'Link Jurnal'; });
    document.querySelectorAll('#journal-grid .journal-actions .solid-button').forEach((button) => { button.textContent = isEnglish ? 'Current Journal' : 'Current Jurnal'; });
    document.querySelectorAll('#journal-grid .journal-actions .submit-button').forEach((button) => { button.textContent = isEnglish ? 'Submit Journal' : 'Submit Jurnal'; });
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
document.querySelectorAll('[data-catalog-indexer].chip').forEach((button) => {
    button.addEventListener('click', () => {
        catalogIndexer = button.dataset.catalogIndexer;
        page = 1;
        document.querySelectorAll('[data-catalog-indexer].chip').forEach((chip) => {
            chip.classList.toggle('selected', chip === button);
            chip.setAttribute('aria-pressed', String(chip === button));
        });
        renderCatalog();
    });
});
document.querySelector('#reset-filters').addEventListener('click', () => {
    search.value = '';
    catalogIndexer = 'all';
    document.querySelectorAll('[data-catalog-indexer].chip').forEach((chip) => {
        const isAll = chip.dataset.catalogIndexer === 'all';
        chip.classList.toggle('selected', isAll);
        chip.setAttribute('aria-pressed', String(isAll));
    });
    document.querySelector('[data-category="Semua Bidang"]').click();
});
document.querySelector('#empty-reset-catalog')?.addEventListener('click', () => {
    document.querySelector('#reset-filters').click();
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

const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
let isHoveringCatalogAction = false;

journalGrid?.addEventListener('pointerover', (event) => {
    isHoveringCatalogAction = Boolean(event.target.closest('a, button'));
});
journalGrid?.addEventListener('pointerout', (event) => {
    if (!event.relatedTarget || !journalGrid.contains(event.relatedTarget)) {
        isHoveringCatalogAction = false;
        return;
    }
    isHoveringCatalogAction = Boolean(event.relatedTarget.closest('a, button'));
});

function shuffleArray(items) {
    for (let index = items.length - 1; index > 0; index--) {
        const randomIndex = Math.floor(Math.random() * (index + 1));
        [items[index], items[randomIndex]] = [items[randomIndex], items[index]];
    }
}

function applyShuffledCatalog(currentSliceSignature) {
    for (let attempt = 0; attempt < 5; attempt++) {
        shuffleArray(cards);
        const nextSliceSignature = getCatalogMatches()
            .slice((page - 1) * pageSize, page * pageSize)
            .map((card) => card.dataset.title)
            .join('|');
        if (nextSliceSignature !== currentSliceSignature) break;
    }

    const fragment = document.createDocumentFragment();
    cards.forEach((card) => fragment.appendChild(card));
    journalGrid.appendChild(fragment);

    renderCatalog();
}

function isCatalogShufflePaused() {
    return !journalGrid
        || document.hidden
        || isHoveringCatalogAction
        || Boolean(document.querySelector('dialog[open]'))
        || document.activeElement === search
        || journalGrid.contains(document.activeElement);
}

function shuffleCatalogCards() {
    if (isCatalogShufflePaused() || pendingSwapTimer) return;

    const currentMatches = getCatalogMatches();
    if (currentMatches.length <= 1) return;

    const currentSliceSignature = currentMatches
        .slice((page - 1) * pageSize, page * pageSize)
        .map((card) => card.dataset.title)
        .join('|');

    if (reducedMotionQuery.matches) {
        applyShuffledCatalog(currentSliceSignature);
        return;
    }

    cards.forEach((card) => {
        if (!card.hidden) {
            setCardContentOpacity(card, '0', 'opacity .18s ease');
        }
    });

    pendingSwapTimer = setTimeout(() => {
        pendingSwapTimer = null;
        if (isCatalogShufflePaused()) {
            cards.forEach((card) => setCardContentOpacity(card, '', ''));
            return;
        }

        applyShuffledCatalog(currentSliceSignature);

        const visibleAfter = cards.filter((card) => !card.hidden);
        visibleAfter.forEach((card) => setCardContentOpacity(card, '0', 'none'));

        requestAnimationFrame(() => requestAnimationFrame(() => {
            visibleAfter.forEach((card) => {
                setCardContentOpacity(card, '1', 'opacity .26s ease');
                setTimeout(() => setCardContentOpacity(card, '', ''), 280);
            });
        }));
    }, 190);
}

const autoShuffleEnabled = journalGrid?.dataset.autoShuffle !== 'false';
const shuffleIntervalMs = Math.max(2000, Number(journalGrid?.dataset.shuffleInterval) || 5000);

if (autoShuffleEnabled) {
    setInterval(shuffleCatalogCards, shuffleIntervalMs);
}
}
let reputableIndexer = 'all';
const reputableSearch = document.querySelector('#reputable-search');
const reputableIndexerLabels = {
    garuda: 'Garuda',
    sinta: 'SINTA',
    scopus: 'Scopus',
    wos: 'Web of Science',
    copernicus: 'Copernicus',
    others: 'Others',
};
function renderReputableCatalog() {
    const query = reputableSearch.value.trim().toLocaleLowerCase('id');
    const reputableCards = [...document.querySelectorAll('#reputable-grid .journal-card')];
    const matchingCards = reputableCards.filter((card) => {
        const indexers = (card.dataset.indexers || '').split(/\s+/).filter(Boolean);
        return (reputableIndexer === 'all' || indexers.includes(reputableIndexer))
            && card.dataset.title.toLocaleLowerCase('id').includes(query);
    });
    reputableCards.forEach((card) => { card.hidden = !matchingCards.includes(card); });
    const isEnglish = document.documentElement.lang === 'en';
    document.querySelectorAll('[data-reputable-filter]').forEach((button) => {
        const key = button.dataset.reputableFilter;
        button.textContent = key === 'all'
            ? (isEnglish ? 'All Indexers' : 'Semua Pengindex')
            : (reputableIndexerLabels[key] || button.dataset.indexerLabel || key);
    });
    document.querySelectorAll('#reputable-grid .journal-actions .outline-button').forEach((button) => { button.textContent = isEnglish ? 'Journal Link' : 'Link Jurnal'; });
    document.querySelectorAll('#reputable-grid .journal-actions .solid-button').forEach((button) => { button.textContent = isEnglish ? 'Current Journal' : 'Current Jurnal'; });
    document.querySelectorAll('#reputable-grid .journal-actions .submit-button').forEach((button) => { button.textContent = isEnglish ? 'Submit Journal' : 'Submit Jurnal'; });
    translateFooterLinks(isEnglish ? 'en' : 'id');
    const count = matchingCards.length;
    const resultCount = document.querySelector('#reputable-result-count');
    if (resultCount) resultCount.textContent = isEnglish ? `${count} journals found.` : `${count} jurnal ditemukan.`;
    const emptyState = document.querySelector('#reputable-empty');
    const emptyStateText = document.querySelector('#reputable-empty-text');
    if (emptyState) {
        emptyState.hidden = count > 0;
    }
    if (emptyStateText) {
        emptyStateText.textContent = isEnglish
            ? 'No reputable journals match this filter yet.'
            : 'Belum ada jurnal bereputasi yang sesuai filter.';
    }
}
if (reputableSearch) {
    reputableSearch.addEventListener('input', renderReputableCatalog);
    document.querySelectorAll('[data-reputable-filter]').forEach((button) => button.addEventListener('click', () => {
        reputableIndexer = button.dataset.reputableFilter;
        document.querySelectorAll('[data-reputable-filter]').forEach((filter) => filter.classList.toggle('selected', filter === button));
        renderReputableCatalog();
    }));
    document.querySelector('#reset-reputable-filters').addEventListener('click', () => {
        reputableSearch.value = '';
        document.querySelector('[data-reputable-filter="all"]').click();
    });
    document.querySelector('#empty-reset-reputable')?.addEventListener('click', () => {
        document.querySelector('#reset-reputable-filters').click();
    });
    document.querySelector('#empty-open-reputable')?.addEventListener('click', () => {
        document.querySelector('#open-reputable-form')?.click();
    });
    renderReputableCatalog();
}
let proceedingCategory = 'Semua Bidang';
let proceedingIndexer = 'all';
const proceedingSearch = document.querySelector('#proceeding-search');
function renderProceedingsCatalog() {
    if (!proceedingSearch) return;
    const query = proceedingSearch.value.trim().toLocaleLowerCase('id');
    const proceedingCards = [...document.querySelectorAll('#proceeding-grid .journal-card')];
    const matchingCards = proceedingCards.filter((card) => {
        const indexers = (card.dataset.indexers || '').split(/\s+/).filter(Boolean);
        return (proceedingCategory === 'Semua Bidang' || card.dataset.category === proceedingCategory)
            && (proceedingIndexer === 'all' || indexers.includes(proceedingIndexer))
            && card.dataset.title.toLocaleLowerCase('id').includes(query);
    });
    proceedingCards.forEach((card) => { card.hidden = !matchingCards.includes(card); });
    const isEnglish = document.documentElement.lang === 'en';
    const allProceedingCategories = document.querySelector('[data-proceeding-category="Semua Bidang"]');
    if (allProceedingCategories) allProceedingCategories.textContent = isEnglish ? 'All Fields' : 'Semua Bidang';
    document.querySelectorAll('[data-proceeding-category]').forEach((button) => {
        if (button.dataset.proceedingCategory === 'Semua Bidang') return;
        button.textContent = isEnglish ? translateCategory(button.dataset.proceedingCategory) : button.dataset.proceedingCategory;
    });
    document.querySelectorAll('[data-proceeding-indexer]').forEach((button) => {
        const key = button.dataset.proceedingIndexer;
        button.textContent = key === 'all'
            ? (isEnglish ? 'All Indexers' : 'Semua Pengindex')
            : (reputableIndexerLabels[key] || button.dataset.indexerLabel || key);
    });
    document.querySelectorAll('#proceeding-grid [data-proceeding-toggle]').forEach((button) => {
        const isExpanded = button.closest('.proceeding-card')?.classList.contains('is-expanded');
        button.textContent = isEnglish
            ? (isExpanded ? 'Show Less' : 'Read More')
            : (isExpanded ? 'Lebih Sedikit' : 'Selengkapnya');
    });
    document.querySelectorAll('#proceeding-grid [data-detail-key]').forEach((label) => {
        const key = label.dataset.detailKey;
        const map = {
            conference: isEnglish ? 'Conference' : 'Penyelenggara',
            isbn: 'e-ISBN',
            publisher: 'Publisher',
            date: isEnglish ? 'Date' : 'Tanggal',
            location: isEnglish ? 'Location' : 'Lokasi',
            info: isEnglish ? 'Website' : 'Tautan',
        };
        if (map[key]) label.textContent = map[key];
    });
    document.querySelectorAll('#proceeding-grid .proceeding-details a').forEach((link) => {
        link.textContent = isEnglish ? 'Conference Info Page' : 'Halaman Info Konferensi';
    });
    document.querySelectorAll('#proceeding-grid .journal-actions .solid-button').forEach((button) => { button.textContent = isEnglish ? 'Journal Proceedings' : 'Prosiding Jurnal'; });
    translateFooterLinks(isEnglish ? 'en' : 'id');
    const count = matchingCards.length;
    const resultCount = document.querySelector('#proceeding-result-count');
    if (resultCount) resultCount.textContent = isEnglish ? `${count} proceedings found.` : `${count} prosiding tersedia.`;
    const emptyState = document.querySelector('#proceeding-empty');
    if (emptyState) emptyState.hidden = count > 0;
}
if (proceedingSearch) {
    proceedingSearch.addEventListener('input', renderProceedingsCatalog);
    document.querySelectorAll('[data-proceeding-toggle]').forEach((button) => button.addEventListener('click', () => {
        const card = button.closest('.proceeding-card');
        if (!card) return;
        const isExpanded = card.classList.toggle('is-expanded');
        const details = card.querySelector('.proceeding-details');
        if (details) details.hidden = !isExpanded;
        button.setAttribute('aria-expanded', String(isExpanded));
        const isEnglish = document.documentElement.lang === 'en';
        button.textContent = isEnglish
            ? (isExpanded ? 'Show Less' : 'Read More')
            : (isExpanded ? 'Lebih Sedikit' : 'Selengkapnya');
    }));
    document.querySelectorAll('[data-proceeding-category]').forEach((button) => button.addEventListener('click', () => {
        proceedingCategory = button.dataset.proceedingCategory;
        document.querySelectorAll('[data-proceeding-category]').forEach((chip) => {
            chip.classList.toggle('selected', chip === button);
            chip.setAttribute('aria-pressed', String(chip === button));
        });
        renderProceedingsCatalog();
    }));
    document.querySelectorAll('[data-proceeding-indexer]').forEach((button) => button.addEventListener('click', () => {
        proceedingIndexer = button.dataset.proceedingIndexer;
        document.querySelectorAll('[data-proceeding-indexer]').forEach((chip) => {
            chip.classList.toggle('selected', chip === button);
            chip.setAttribute('aria-pressed', String(chip === button));
        });
        renderProceedingsCatalog();
    }));
    document.querySelector('#reset-proceeding-filters')?.addEventListener('click', () => {
        proceedingSearch.value = '';
        proceedingIndexer = 'all';
        document.querySelectorAll('[data-proceeding-indexer]').forEach((chip) => {
            const isAll = chip.dataset.proceedingIndexer === 'all';
            chip.classList.toggle('selected', isAll);
            chip.setAttribute('aria-pressed', String(isAll));
        });
        document.querySelector('[data-proceeding-category="Semua Bidang"]')?.click();
    });
    document.querySelector('#empty-reset-proceeding')?.addEventListener('click', () => {
        document.querySelector('#reset-proceeding-filters')?.click();
    });
    renderProceedingsCatalog();
}
const teamTrack = document.querySelector('#team-track');
const teamPrev = document.querySelector('#team-prev');
const teamNext = document.querySelector('#team-next');
const teamDots = document.querySelector('#team-dots');
const teamCards = [...document.querySelectorAll('[data-person-role]')];
let teamRole = 'all';
let teamLastCols = 0;

function updateTeamFilterLabels(isEnglish = document.documentElement.lang === 'en') {
    const editorCount = teamCards.filter((card) => card.dataset.personRole === 'Editor').length;
    const reviewerCount = teamCards.length - editorCount;
    const counts = {
        all: teamCards.length,
        Editor: editorCount,
        Reviewer: reviewerCount,
    };

    document.querySelectorAll('.team-filters [data-role]').forEach((button) => {
        const role = button.dataset.role;
        const roleLabel = isEnglish
            ? (role === 'all' ? 'All' : role === 'Editor' ? 'Editors' : 'Reviewers')
            : (role === 'all' ? 'Semua' : role);
        button.textContent = `${roleLabel} (${counts[role] ?? 0})`;
    });
}

function getTeamColumns() {
    if (window.innerWidth < 601) return 1;
    if (window.innerWidth < 1024) return 2;
    return 4;
}

function getTeamSlideStep() {
    return teamTrack ? teamTrack.clientWidth + 20 : 1;
}

function updateTeamSliderControls() {
    if (!teamTrack || !teamDots) return;
    const slides = [...teamTrack.querySelectorAll('.team-slide')];
    const slideCount = slides.length;
    const hasMultipleSlides = slideCount > 1;
    if (teamPrev) teamPrev.hidden = !hasMultipleSlides;
    if (teamNext) teamNext.hidden = !hasMultipleSlides;
    teamDots.hidden = !hasMultipleSlides;
    if (!hasMultipleSlides) return;
    const activeIndex = Math.min(
        slideCount - 1,
        Math.max(0, Math.round(teamTrack.scrollLeft / getTeamSlideStep())),
    );
    if (teamPrev) teamPrev.disabled = activeIndex === 0;
    if (teamNext) teamNext.disabled = activeIndex === slideCount - 1;
    teamDots.querySelectorAll('.team-slider-dot').forEach((dot, index) => {
        const isActive = index === activeIndex;
        dot.classList.toggle('active', isActive);
        dot.setAttribute('aria-current', isActive ? 'true' : 'false');
    });
}

function renderTeamSlider() {
    if (!teamTrack) return;
    const cols = getTeamColumns();
    teamLastCols = cols;
    const perSlide = cols * 2;
    const visibleCards = teamCards.filter((card) => teamRole === 'all' || card.dataset.personRole === teamRole);
    teamCards.forEach((card) => { card.hidden = !visibleCards.includes(card); });
    teamTrack.replaceChildren();
    if (teamDots) teamDots.replaceChildren();
    const slideCount = Math.max(1, Math.ceil(visibleCards.length / perSlide));
    for (let slideIndex = 0; slideIndex < slideCount; slideIndex++) {
        const slide = document.createElement('div');
        slide.className = 'team-slide';
        visibleCards.slice(slideIndex * perSlide, (slideIndex + 1) * perSlide).forEach((card) => slide.append(card));
        teamTrack.append(slide);
        if (teamDots && slideCount > 1) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'team-slider-dot';
            dot.setAttribute('aria-label', `Slide ${slideIndex + 1}`);
            dot.addEventListener('click', () => {
                teamTrack.scrollTo({ left: slideIndex * getTeamSlideStep(), behavior: 'smooth' });
            });
            teamDots.append(dot);
        }
    }
    teamTrack.scrollLeft = 0;
    updateTeamSliderControls();
}

if (teamTrack) {
    teamPrev?.addEventListener('click', () => {
        teamTrack.scrollBy({ left: -getTeamSlideStep(), behavior: 'smooth' });
    });
    teamNext?.addEventListener('click', () => {
        teamTrack.scrollBy({ left: getTeamSlideStep(), behavior: 'smooth' });
    });
    teamTrack.addEventListener('scroll', updateTeamSliderControls, { passive: true });
    window.addEventListener('resize', () => {
        if (getTeamColumns() !== teamLastCols) {
            renderTeamSlider();
        } else {
            updateTeamSliderControls();
        }
    });
    renderTeamSlider();
}

document.querySelectorAll('[data-role]').forEach((button) => button.addEventListener('click', () => {
    teamRole = button.dataset.role;
    document.querySelectorAll('[data-role]').forEach((chip) => {
        chip.classList.toggle('selected', chip === button);
        chip.setAttribute('aria-pressed', String(chip === button));
    });
    renderTeamSlider();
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
setupFormModal('#submission-dialog', '#open-submission-modal', ['#close-submission-modal', '#cancel-submission-modal']);
setupFormModal('#manager-dialog', '#open-manager-form', ['#close-manager-form', '#cancel-manager-form']);
setupFormModal('#reputable-dialog', '#open-reputable-form', ['#close-reputable-form', '#cancel-reputable-form']);
const submissionSearch = document.querySelector('#submission-search');
const submissionItems = [...document.querySelectorAll('#submission-journal-list .submission-journal-item')];
const submissionEmpty = document.querySelector('#submission-empty');
function filterSubmissionJournals() {
    if (!submissionSearch) return;
    const query = submissionSearch.value.trim().toLocaleLowerCase('id');
    let visibleCount = 0;
    submissionItems.forEach((item) => {
        const matches = (item.dataset.title || '').toLocaleLowerCase('id').includes(query);
        item.hidden = !matches;
        if (matches) visibleCount++;
    });
    if (submissionEmpty) {
        submissionEmpty.hidden = visibleCount > 0;
    }
}
if (submissionSearch) {
    submissionSearch.addEventListener('input', filterSubmissionJournals);
    document.querySelector('#open-submission-modal')?.addEventListener('click', () => {
        submissionSearch.value = '';
        filterSubmissionJournals();
    });
}
let toastTimer;
document.querySelectorAll('[data-notice]').forEach((button) => button.addEventListener('click', () => {
    const toast = document.querySelector('#toast');
    toast.textContent = button.dataset.notice;
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.hidden = true; }, 5000);
}));
const applyTeamRoleFilter = (role) => {
    const roleButton = document.querySelector(`.team-filters [data-role="${role}"]`);
    if (roleButton) {
        roleButton.click();
    }
};
document.querySelectorAll('[data-nav-role]').forEach((link) => link.addEventListener('click', (event) => {
    const role = link.dataset.navRole;
    const teamSection = document.querySelector('#pengelola');
    document.querySelector('.main-nav')?.classList.remove('open');
    document.querySelector('.mobile-toggle')?.setAttribute('aria-expanded', 'false');
    if (teamSection && role) {
        event.preventDefault();
        applyTeamRoleFilter(role);
        teamSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}));
const requestedRole = new URLSearchParams(window.location.search).get('role');
if (requestedRole === 'Editor' || requestedRole === 'Reviewer') {
    applyTeamRoleFilter(requestedRole);
}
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
    if (!categoryName) return '';
    const categories = {
        'IT & Computer Science': 'IT & Computer Science',
        'Natural Science & Environment': 'Natural Science & Environment',
        'Tourism & Hospitality': 'Tourism & Hospitality',
        'Culture & Anthropology': 'Culture & Anthropology',
        Interdisciplinary: 'Interdisciplinary',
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
    if (notice.includes('submit jurnal')) return 'The journal submission link has not been added yet.';
    if (notice.includes('prosiding jurnal')) return 'The journal proceedings link has not been added yet.';
    if (notice.includes('belum tersedia')) return 'This link is not available yet.';
    if (notice.includes('belum ditambahkan')) return 'This journal link has not been added yet.';
    if (notice.includes('Formulir pendaftaran pengelola')) return 'The manager registration form is not available yet.';
    if (notice.includes('Alamat OJS')) return 'The OJS link for this journal has not been added yet.';
    return notice;
}
const navTranslations = {
    Beranda: 'Home',
    Jurnal: 'Journals',
    Prosiding: 'Proceedings',
    'Daftar Jurnal': 'Journal Directory',
    Crashiding: 'Proceedings',
    Croshiding: 'Proceedings',
    'Book Chapter': 'Book Chapters',
    Manajemen: 'Management',
    'Jurnal Manajemen': 'Journal Management',
    'Reputable Journal': 'Reputable Journals',
    'Reputable Jurnal': 'Reputable Journals',
};
function translateNavLinks(language) {
    document.querySelectorAll('.main-nav a').forEach((link) => {
        link.dataset.originalLabel ??= link.textContent.trim();
        link.textContent = language === 'en' ? (navTranslations[link.dataset.originalLabel] || link.dataset.originalLabel) : link.dataset.originalLabel;
    });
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
    Prosiding: 'Proceedings',
    Croshiding: 'Proceedings',
    Book: 'Books',
    'Reputable Journal': 'Reputable Journals',
    'Reputable Jurnal': 'Reputable Journals',
    Manajemen: 'Management',
    'Jurnal Manajemen': 'Journal Management',
    'Jelajahi Jurnal': 'Explore Journals',
    'Cari Jurnal': 'Find a Journal',
};
function translateFooterLinks(language) {
    document.querySelectorAll('.footer-links a, .footer-grid > div:nth-child(3) a').forEach((link) => {
        link.dataset.originalLabel ??= link.textContent.trim();
        link.textContent = language === 'en' ? (footerTranslations[link.dataset.originalLabel] || link.dataset.originalLabel) : link.dataset.originalLabel;
    });
}
const dynamicSettingTranslations = [
    {
        selector: '.hero-copy h1',
        defaults: ['E-Journal Denpasar Institute'],
        en: 'E-Journal Denpasar Institute',
    },
    {
        selector: '.hero-copy p',
        defaults: ['Portal Resmi Jurnal Ilmiah & Publikasi Akademik Denpasar Institute'],
        en: 'Official Denpasar Institute Scholarly Journal & Academic Publication Portal',
    },
    {
        selector: '.hero-copy small',
        defaults: ['Dikelola oleh akademisi, peneliti dan mahasiswa seluruh Indonesia.'],
        en: 'Managed by academics, researchers, and students across Indonesia.',
    },
    {
        selector: '.footer-grid > div:first-child > p',
        defaults: [
            'Portal Jurnal Ilmiah resmi dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute',
            'Portal jurnal ilmiah resmi yang dikelola oleh Lembaga Riset & Pengembangan SDM Denpasar Institute.',
        ],
        en: 'The official scholarly journal portal managed by the Denpasar Institute Research and Human Resources Development Agency.',
    },
    {
        selector: '.footer-grid > div:last-child > p',
        defaults: ['Dikelola secara profesional untuk memajukan publikasi penelitian dan diseminasi ilmu pengetahuan.'],
        en: 'Professionally managed to advance research publication and knowledge dissemination.',
    },
];
const languageLabels = {
    id: {
        '.topbar > .site-container > div:last-child > a': 'Portal Anggota',
        '.search-jump': document.querySelector('#proceeding-search') ? 'Cari Prosiding' : 'Cari Jurnal',
        '.hero-copy .button-white': 'Jelajahi Jurnal',
        '.hero-copy .button-accent': 'Kirim Naskah',
        '.catalog .section-heading h2': 'Jelajahi Jurnal',
        '.catalog .section-heading p': 'Temukan publikasi ilmiah sesuai bidang minat Anda.',
        '.reputable-page .section-heading h2': 'Reputable Journal',
        '.reputable-page .section-heading p': 'Jelajahi jurnal bereputasi nasional dan internasional.',
        '#reputable-empty-text': 'Belum ada jurnal bereputasi yang sesuai filter.',
        '#empty-reset-reputable': 'Tampilkan semua jurnal',
        '#empty-open-reputable': 'Ajukan Jurnal',
        '#journal-search': 'Cari jurnal berdasarkan judul, singkatan, atau ISSN...',
        '#reputable-search': 'Cari jurnal berdasarkan judul, singkatan, atau ISSN...',
        '.catalog .category-row:nth-of-type(1) > strong': 'Kategori:',
        '.catalog .category-row:nth-of-type(2) > strong': 'Pengindex:',
        '.reputable-page .category-row > strong': 'Pengindex:',
        '[data-category="Semua Bidang"]': 'Semua Bidang',
        '#reset-filters': 'Reset Filter',
        '#reset-reputable-filters': 'Reset Filter',
        '#empty-state-text': 'Tidak ada jurnal yang sesuai. Coba kata kunci atau kategori lain.',
        '#empty-reset-catalog': 'Tampilkan semua jurnal',
        '#previous-page': '‹ Sebelum',
        '#next-page': 'Lanjut ›',
        '.team-heading h2': 'Dewan Editor & Reviewer',
        '.team-heading p': `Jajaran editor dan reviewer profesional yang menjaga standar kualitas publikasi ilmiah di lingkungan ${document.querySelector('.brand strong')?.textContent || 'Denpasar Institute'}.`,
        '#open-manager-form': 'Daftar',
        '#open-reputable-form': 'Ajukan Jurnal',
        '#prosiding .section-heading h2': 'Prosiding',
        '#prosiding .section-heading p': 'Telusuri kumpulan prosiding seminar, konferensi, dan simposium ilmiah.',
        '#proceeding-search': 'Cari prosiding berdasarkan judul, singkatan, atau ISBN/ISSN...',
        '#prosiding .category-row:nth-of-type(1) > strong': 'Kategori:',
        '#prosiding .category-row:nth-of-type(2) > strong': 'Pengindex:',
        '#reset-proceeding-filters': 'Reset Filter',
        '#proceeding-empty-text': 'Belum ada prosiding yang sesuai filter.',
        '#empty-reset-proceeding': 'Tampilkan semua prosiding',
        '.footer-grid > div:nth-child(2) h3': 'Tautan Penting',
        '.footer-grid > div:nth-child(3) h3': 'Navigasi Portal',
        '#submission-dialog-title': 'Pilih Jurnal untuk Kirim Naskah',
        '#submission-dialog .manager-dialog-subtitle': 'Pilih salah satu jurnal yang tersedia di bawah ini untuk langsung menuju halaman jurnal tujuan.',
        '#submission-search': 'Cari jurnal berdasarkan nama, singkatan, ISSN, atau bidang...',
        '#submission-empty': 'Tidak ada jurnal yang sesuai dengan pencarian Anda.',
        '#submission-portal-link': 'Portal OJS Utama ↗',
        '#cancel-submission-modal': 'Tutup',
        '#manager-dialog-title': 'Form Pendaftaran Sebagai Manajer, Editor, dan/atau Reviewer',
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
        '#manager-dialog label[for="mf-whatsapp"]': 'HP/ Whatsapp',
        '#manager-dialog label[for="mf-email"]': 'Email',
        '#manager-dialog label[for="mf-affiliation"]': 'Afiliasi/Institusi',
        '#manager-dialog label[for="mf-field-of-study"]': 'Bidang Ilmu',
        '#manager-dialog label[for="mf-address"]': 'Alamat',
        '#manager-dialog fieldset:nth-of-type(1) legend': 'Memiliki Pengalaman sebagai Editor atau Reviewer',
        '#manager-dialog fieldset:nth-of-type(2) legend': 'Daftar Sebagai (boleh pilih lebih dari satu)',
        '#manager-dialog fieldset:nth-of-type(3) legend': 'Daftar pada Jurnal (boleh pilih lebih dari satu)',
        '#manager-dialog label[for="mf-short-profile"]': 'Tuliskan Profil Singkat',
        '#manager-dialog label[for="mf-photo"]': 'Unggah Foto Setengah Badan untuk dimuat di web Jurnal Denpasar Institute (JPEG Max. 9 MB)',
        '#manager-dialog #mf-photo + .field-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 9 MB.',
        '#manager-dialog fieldset:nth-of-type(4) legend': 'Saya bersedia menjadi anggota tim editors dan/atau reviewers. Foto & Profil singkat diri saya boleh dicantumkan di website Denpasar Institute.',
        '#manager-dialog label[for="mf-statement"]': 'Unggah Surat Pernyataan',
        '#manager-dialog label[for="mf-cv"]': 'Unggah CV',
        '#manager-dialog .manager-form-actions #cancel-manager-form': 'Batal',
        '#manager-dialog .manager-form-actions button[type="submit"]': 'Daftar sebagai Pengelola',
        '#reputable-dialog-title': 'Form Reputable Journal',
        '#reputable-dialog .manager-dialog-subtitle': 'Ajukan data jurnal bereputasi untuk ditinjau dan ditampilkan oleh admin di portal.',
        '#reputable-dialog .manager-alert-error strong': 'Mohon periksa kembali isian berikut:',
        '#reputable-dialog label[for="rj-title"]': 'Nama Jurnal',
        '#reputable-dialog label[for="rj-code"]': 'Singkatan Jurnal',
        '#reputable-dialog label[for="rj-issn"]': 'E-ISSN',
        '#reputable-dialog label[for="rj-publisher"]': 'Penerbit',
        '#reputable-dialog label[for="rj-email"]': 'Email Resmi',
        '#reputable-dialog fieldset legend': 'Link Pengindex',
        '#reputable-dialog label[for="rj-journal-url"]': 'Link Jurnal (Button Link Jurnal)',
        '#reputable-dialog label[for="rj-ojs-url"]': 'Link Current Jurnal (Button Current Jurnal)',
        '#reputable-dialog label[for="rj-cover"]': 'Unggah Cover Jurnal',
        '#reputable-dialog #rj-cover + .field-hint': 'Format gambar (JPEG/PNG/WEBP), maksimal 4 MB.',
        '#reputable-dialog label[for="rj-description"]': 'Deskripsi Jurnal',
        '#reputable-dialog .manager-form-actions #cancel-reputable-form': 'Batal',
        '#reputable-dialog .manager-form-actions button[type="submit"]': 'Ajukan Jurnal',
    },
    en: {
        '.topbar > .site-container > div:last-child > a': 'Member Portal',
        '.search-jump': document.querySelector('#proceeding-search') ? 'Find Proceedings' : 'Find a Journal',
        '.hero-copy .button-white': 'Explore Journals',
        '.hero-copy .button-accent': 'Submit a Manuscript',
        '.catalog .section-heading h2': 'Explore Journals',
        '.catalog .section-heading p': 'Discover scholarly publications in your field of interest.',
        '.reputable-page .section-heading h2': 'Reputable Journals',
        '.reputable-page .section-heading p': 'Explore nationally and internationally reputable journals.',
        '#reputable-empty-text': 'No reputable journals match this filter yet.',
        '#empty-reset-reputable': 'Show all journals',
        '#empty-open-reputable': 'Submit a Journal',
        '#journal-search': 'Search journals by title, abbreviation, or ISSN...',
        '#reputable-search': 'Search journals by title, abbreviation, or ISSN...',
        '.catalog .category-row:nth-of-type(1) > strong': 'Category:',
        '.catalog .category-row:nth-of-type(2) > strong': 'Indexer:',
        '.reputable-page .category-row > strong': 'Indexer:',
        '[data-category="Semua Bidang"]': 'All Fields',
        '#reset-filters': 'Reset Filters',
        '#reset-reputable-filters': 'Reset Filters',
        '#empty-state-text': 'No journals match your search or category.',
        '#empty-reset-catalog': 'Show all journals',
        '#previous-page': '‹ Previous',
        '#next-page': 'Next ›',
        '.team-heading h2': 'Editorial Board & Reviewers',
        '.team-heading p': `Our professional editors and reviewers uphold scholarly publishing standards at ${document.querySelector('.brand strong')?.textContent || 'Denpasar Institute'}.`,
        '#open-manager-form': 'Register',
        '#open-reputable-form': 'Submit a Journal',
        '#prosiding .section-heading h2': 'Proceedings',
        '#prosiding .section-heading p': 'Browse scholarly seminar, conference, and symposium proceedings.',
        '#proceeding-search': 'Search proceedings by title, abbreviation, or ISBN/ISSN...',
        '#prosiding .category-row:nth-of-type(1) > strong': 'Category:',
        '#prosiding .category-row:nth-of-type(2) > strong': 'Indexer:',
        '#reset-proceeding-filters': 'Reset Filters',
        '#proceeding-empty-text': 'No proceedings match this filter yet.',
        '#empty-reset-proceeding': 'Show all proceedings',
        '.footer-grid > div:nth-child(2) h3': 'Useful Links',
        '.footer-grid > div:nth-child(3) h3': 'Portal Navigation',
        '#submission-dialog-title': 'Choose a Journal to Submit',
        '#submission-dialog .manager-dialog-subtitle': 'Select one of the available journals below to open its journal page.',
        '#submission-search': 'Search journals by name, abbreviation, ISSN, or field...',
        '#submission-empty': 'No journals match your search.',
        '#submission-portal-link': 'Main OJS Portal ↗',
        '#cancel-submission-modal': 'Close',
        '#manager-dialog-title': 'Manager, Editor, and/or Reviewer Registration Form',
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
        '#manager-dialog label[for="mf-cv"]': 'Upload CV',
        '#manager-dialog .manager-form-actions #cancel-manager-form': 'Cancel',
        '#manager-dialog .manager-form-actions button[type="submit"]': 'Apply as Manager',
        '#reputable-dialog-title': 'Reputable Journal Form',
        '#reputable-dialog .manager-dialog-subtitle': 'Submit a reputable journal for review and publication on the portal.',
        '#reputable-dialog .manager-alert-error strong': 'Please review the following fields:',
        '#reputable-dialog label[for="rj-title"]': 'Journal Name',
        '#reputable-dialog label[for="rj-code"]': 'Journal Abbreviation',
        '#reputable-dialog label[for="rj-issn"]': 'E-ISSN',
        '#reputable-dialog label[for="rj-publisher"]': 'Publisher',
        '#reputable-dialog label[for="rj-email"]': 'Official Email',
        '#reputable-dialog fieldset legend': 'Indexing Links',
        '#reputable-dialog label[for="rj-journal-url"]': 'Journal link (Journal Link button)',
        '#reputable-dialog label[for="rj-ojs-url"]': 'Current journal link (Current Journal button)',
        '#reputable-dialog label[for="rj-cover"]': 'Upload Journal Cover',
        '#reputable-dialog #rj-cover + .field-hint': 'Image formats (JPEG/PNG/WEBP), up to 4 MB.',
        '#reputable-dialog label[for="rj-description"]': 'Journal Description',
        '#reputable-dialog .manager-form-actions #cancel-reputable-form': 'Cancel',
        '#reputable-dialog .manager-form-actions button[type="submit"]': 'Submit a Journal',
    },
};
function applyLanguage(language) {
    const translations = languageLabels[language];
    selectedLanguage = language;
    languageCurrent.textContent = language === 'id' ? 'Indonesia' : 'English';
    languageFlag.className = `language-flag ${language === 'id' ? 'flag-id' : 'flag-gb'}`;
    document.documentElement.lang = language;
    dynamicSettingTranslations.forEach(({ selector, defaults, en }) => {
        const element = document.querySelector(selector);
        if (!element) return;
        element.dataset.dbSourceText ??= element.textContent.trim();
        const sourceText = element.dataset.dbSourceText;
        element.textContent = language === 'en' && defaults.includes(sourceText) ? en : sourceText;
    });
    const copyrightElement = document.querySelector('.copyright');
    if (copyrightElement) {
        copyrightElement.dataset.dbSourceText ??= copyrightElement.textContent.trim();
        copyrightElement.textContent = language === 'en'
            ? copyrightElement.dataset.dbSourceText.replace('Semua Hak Cipta Dilindungi.', 'All Rights Reserved.')
            : copyrightElement.dataset.dbSourceText;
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
    document.querySelectorAll('#submission-journal-list .submission-journal-cta').forEach((element) => {
        element.textContent = language === 'en' ? 'Open Journal ↗' : 'Buka Jurnal ↗';
    });
    document.querySelectorAll('[data-notice]').forEach((button) => {
        button.dataset.noticeId ??= button.dataset.notice;
        button.dataset.notice = language === 'en' ? translateNotice(button.dataset.noticeId) : button.dataset.noticeId;
    });
    document.querySelectorAll('[data-detail-title]').forEach((button) => {
        button.dataset.detailCategoryDisplay = language === 'en' ? translateCategory(button.dataset.detailCategory) : button.dataset.detailCategory;
    });
    translateNavLinks(language);
    updateTeamFilterLabels(language === 'en');
    if (search) renderCatalog();
    if (reputableSearch) renderReputableCatalog();
    if (proceedingSearch) renderProceedingsCatalog();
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
