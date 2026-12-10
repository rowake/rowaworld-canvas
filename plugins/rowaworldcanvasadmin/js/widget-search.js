const widgetSearch = document.querySelector('[data-widget-search]');
if (widgetSearch) {
    const field = widgetSearch.querySelector('input');
    const area = widgetSearch.querySelector('[data-widget-search-area]');
    const status = widgetSearch.querySelector('[data-widget-search-status]');
    const category = widgetSearch.querySelector('[data-widget-search-category]');
    const library = widgetSearch.closest('section');
    const empty = library.querySelector('[data-widget-search-empty]');
    const view = widgetSearch.querySelector('[data-widget-view]');
    const list = library.querySelector('[data-widget-list]');
    const favoritesFilter = widgetSearch.querySelector('[data-widget-favorites-filter]');
    const favoritesOnly = favoritesFilter.querySelector('input');
    const storageKey = 'rowaworld-canvas-widget-favorites:' + widgetSearch.dataset.widgetFavoritesKey;
    let favorites = new Set();
    try {
        const stored = JSON.parse(localStorage.getItem(storageKey));
        if (Array.isArray(stored)) favorites = new Set(stored.filter((id) => typeof id === 'string'));
    } catch {
        // The current page can still keep favorites if browser storage is unavailable.
    }
    const normalize = (value) => value.normalize('NFC').toLowerCase().replace(/\s+/g, ' ').trim();
    const items = Array.from(library.querySelectorAll('[data-widget-search-item]'), (item) => ({
        item,
        areas: item.dataset.widgetSearchAreas.split(' ').filter(Boolean),
        name: normalize(item.querySelector('[data-widget-search-name]').textContent),
        text: normalize(item.querySelector('[data-widget-search-text]').textContent)
    }));

    function updateWidgetSearch() {
        const query = normalize(field.value);
        let matches = 0;
        for (const { item, areas, name, text } of items) {
            const matchesArea = area.value === 'unassigned'
                ? areas.length === 0
                : area.value === '' || areas.includes(area.value);
            const matchesStatus = status.value === '' || item.dataset.widgetStatus === status.value;
            const matchesCategory = category.value === '' || item.dataset.widgetCategory === category.value;
            const matchesFavorite = !favoritesOnly.checked || favorites.has(item.dataset.widgetId);
            item.hidden = !matchesArea || !matchesStatus || !matchesCategory || !matchesFavorite
                || (!name.includes(query) && !text.includes(query));
            if (!item.hidden) matches++;
        }
        const message = matches ? '' : empty.dataset.widgetSearchEmpty;
        if (empty.textContent !== message) empty.textContent = message;
    }

    function updateView() {
        const cards = view.value === 'cards';
        list.classList.toggle('canvas-widget-list-cards', cards);
        for (const className of ['row', 'row-cols-1', 'row-cols-lg-2', 'g-2', 'list-unstyled']) {
            list.classList.toggle(className, cards);
        }
        for (const { item } of items) {
            const details = item.firstElementChild;
            for (const className of ['border', 'rounded', 'p-3', 'h-100']) {
                details.classList.toggle(className, cards);
            }
            item.classList.toggle('w-100', cards && details.open);
        }
    }

    for (const { item } of items) {
        const activity = item.querySelector('[data-widget-activity]');
        if (activity?.form) {
            const form = activity.form;
            const submit = form.querySelector('button[name="canvas_save_general"]');
            activity.disabled = false;
            form.hidden = true;
            activity.addEventListener('change', () => {
                form.elements.namedItem('canvas_widget[inactive]').value = activity.checked ? '0' : '1';
                form.requestSubmit(submit);
            });
        }
        const button = item.querySelector('[data-widget-favorite]');
        const indicator = button.querySelector('[data-widget-favorite-indicator]');
        const id = item.dataset.widgetId;
        const updateButton = () => {
            const selected = favorites.has(id);
            button.setAttribute('aria-pressed', String(selected));
            button.classList.toggle('active', selected);
            if (indicator) indicator.hidden = !selected;
        };
        button.addEventListener('click', () => {
            if (favorites.has(id)) favorites.delete(id);
            else favorites.add(id);
            try {
                localStorage.setItem(storageKey, JSON.stringify([...favorites]));
            } catch {
                // Keep the selection for the current page.
            }
            updateButton();
            updateWidgetSearch();
            if (item.hidden) favoritesOnly.focus();
        });
        updateButton();
        button.hidden = false;
    }
    favoritesOnly.addEventListener('change', updateWidgetSearch);
    favoritesFilter.hidden = false;

    view.addEventListener('change', updateView);
    for (const { item } of items) {
        const details = item.firstElementChild;
        details.addEventListener('toggle', () => item.classList.toggle('w-100', view.value === 'cards' && details.open));
    }
    updateView();
    field.addEventListener('input', updateWidgetSearch);
    area.addEventListener('change', updateWidgetSearch);
    status.addEventListener('change', updateWidgetSearch);
    category.addEventListener('change', updateWidgetSearch);
    updateWidgetSearch();
    widgetSearch.hidden = false;
}
