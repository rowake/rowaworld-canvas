(() => {
    const root = document.documentElement;
    const {canvasColorDefault, canvasColorModes, canvasColorStorage} = root.dataset;
    const allowed = canvasColorModes?.split(' ') ?? [];
    const preference = window.matchMedia('(prefers-color-scheme: dark)');
    let choice = '';

    if (canvasColorStorage) {
        try {
            const saved = window.localStorage.getItem(canvasColorStorage);
            if (allowed.includes(saved)) choice = saved;
        } catch {
            // The configured mode applies if browser storage is unavailable.
        }
    }

    const update = () => {
        const mode = choice || canvasColorDefault;
        root.dataset.bsTheme = mode === 'auto' ? (preference.matches ? 'dark' : 'light') : mode;
    };

    update();
    preference.addEventListener('change', update);

    document.addEventListener('DOMContentLoaded', () => {
        const control = document.querySelector('[data-canvas-color-control]');
        if (!control) return;
        const select = control.querySelector('[data-canvas-color-select]');
        select.value = choice;
        control.hidden = false;
        control.classList.add('d-flex');
        select.addEventListener('change', () => {
            choice = allowed.includes(select.value) ? select.value : '';
            try {
                if (choice) window.localStorage.setItem(canvasColorStorage, choice);
                else window.localStorage.removeItem(canvasColorStorage);
            } catch {
                // The selection still applies until the next page load.
            }
            update();
        });
    });
})();
