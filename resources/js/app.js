const filters = document.querySelector('[data-filters]');

// Rows open to show notes, alternatives and the edit link. Clicking anywhere on a row
// toggles it, except on its links.
document.querySelector('[data-rows]')?.addEventListener('click', (event) => {
    const row = event.target.closest('[data-row]');
    if (!row || event.target.closest('a') || getSelection().toString()) return;

    const open = row.toggleAttribute('data-open');
    row.querySelector('[data-toggle]').setAttribute('aria-expanded', open);
});

if (filters) {
    const tbody = document.querySelector('[data-rows]');
    const rows = [...tbody.querySelectorAll('[data-row]')];
    const visibleCount = document.querySelector('[data-visible-count]');
    const empty = document.querySelector('[data-empty]');
    const field = (name) => filters.querySelector(`[data-filter="${name}"]`);
    const sortSelect = filters.querySelector('[data-sort]');
    const languages = [...field('language').options].map((option) => option.value).filter(Boolean);

    const apply = () => {
        const search = field('search').value.trim().toLowerCase();
        const language = field('language').value;
        const status = field('status').value;
        const party = field('party').value;
        const sort = sortSelect.value;

        const matches = (row) => {
            if (search && !row.dataset.search.includes(search)) return false;
            if (party === 'first' && row.dataset.firstParty !== '1') return false;
            if (party === 'third' && row.dataset.firstParty === '1') return false;
            if (status) {
                const checked = language ? [language] : languages;
                if (!checked.some((key) => row.dataset[`status${key[0].toUpperCase()}${key.slice(1)}`] === status)) return false;
            }
            return true;
        };

        const sorted = [...rows].sort((a, b) =>
            sort === 'name'
                ? a.dataset.name.localeCompare(b.dataset.name)
                : Number(b.dataset[sort]) - Number(a.dataset[sort]),
        );

        let rank = 0;
        for (const row of sorted) {
            const visible = matches(row);
            row.hidden = !visible;
            if (visible) row.querySelector('[data-rank]').textContent = ++rank;
            tbody.appendChild(row);
        }

        visibleCount.textContent = rank;
        empty.classList.toggle('hidden', rank > 0);

        const params = new URLSearchParams();
        if (search) params.set('q', search);
        if (language) params.set('language', language);
        if (status) params.set('status', status);
        if (party) params.set('party', party);
        if (sort !== 'monthly') params.set('sort', sort);
        history.replaceState(null, '', params.size ? `?${params}` : location.pathname);
    };

    // Restore filters from the URL so filtered views are shareable.
    const params = new URLSearchParams(location.search);
    field('search').value = params.get('q') ?? '';
    field('language').value = params.get('language') ?? '';
    field('status').value = params.get('status') ?? '';
    field('party').value = params.get('party') ?? '';
    sortSelect.value = params.get('sort') ?? 'monthly';

    filters.addEventListener('input', apply);
    filters.addEventListener('change', apply);

    if (params.size) apply();
}
