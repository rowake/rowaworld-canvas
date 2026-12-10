(() => {
    const toggle = document.getElementById('canvas-toc-toggle');
    const panel = document.getElementById('canvas-toc-panel');
    bootstrap.Dropdown.getOrCreateInstance(toggle);
    if (toggle.dataset.canvasTocState !== 'remember') return;

    const key = 'rowaworld_canvas.toc.overlay.' + new URL('.', document.baseURI).pathname;

    try {
        if (window.localStorage.getItem(key) === 'open') {
            toggle.classList.add('show');
            panel.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
        }
    } catch {
        // The overlay still works when browser storage is unavailable.
    }

    const saveState = (state) => {
        try {
            window.localStorage.setItem(key, state);
        } catch {
            // The chosen state still applies on the current page.
        }
    };

    toggle.addEventListener('shown.bs.dropdown', () => saveState('open'));
    toggle.addEventListener('hidden.bs.dropdown', () => saveState('closed'));
})();
