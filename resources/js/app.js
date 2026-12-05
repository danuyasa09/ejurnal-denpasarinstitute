const cards = [...document.querySelectorAll('.journal-card')];
const search = document.querySelector('#journal-search');
let category = 'Semua Bidang';
let page = 1;
const pageSize = 9;

function renderCatalog() {
    const query = search.value.trim().toLocaleLowerCase('id');
    const matches = cards.filter((card) => (category === 'Semua Bidang' || card.dataset.category === category)
        && card.dataset.title.toLocaleLowerCase('id').includes(query));
    const pageCount = Math.max(1, Math.ceil(matches.length / pageSize));
    page = Math.min(page, pageCount);
    cards.forEach((card) => { card.hidden = true; });
    matches.slice((page - 1) * pageSize, page * pageSize).forEach((card) => { card.hidden = false; });
    document.querySelector('#result-count').textContent = matches.length
        ? `Menampilkan ${(page - 1) * pageSize + 1}–${Math.min(page * pageSize, matches.length)} dari ${matches.length} jurnal.`
        : 'Menampilkan 0 jurnal.';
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
document.querySelector('.dialog-close').addEventListener('click', () => dialog.close());
dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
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
renderCatalog();
