(() => {
    const sidebar = document.getElementById('rowaworld-canvas-sidebar');
    const toggle = document.getElementById('rowaworld-canvas-sidebar-toggle');
    const offcanvasToggle = document.querySelector('[data-bs-toggle="offcanvas"][data-bs-target="#rowaworld-canvas-sidebar"]');
    const {canvasTabletBreakpoint, canvasDesktopBreakpoint} = document.documentElement.dataset;
    const tablet = window.matchMedia(`(min-width: ${canvasTabletBreakpoint}px)`);
    const desktop = window.matchMedia(`(min-width: ${canvasDesktopBreakpoint}px)`);
    const rememberState = sidebar.dataset.rememberState === 'true';
    const storagePrefix = 'rowaworld_canvas.sidebar.' + new URL('.', document.baseURI).pathname;

    const storageKey = () => storagePrefix + (desktop.matches ? 'desktop' : 'tablet');

    const readPreference = (key) => {
        try {
            return window.localStorage.getItem(key);
        } catch {
            return null;
        }
    };

    const savePreference = (key, value) => {
        try {
            window.localStorage.setItem(key, String(value));
        } catch {
            // The chosen state still applies on the current page.
        }
    };

    const applyState = (expanded) => {
        sidebar.dataset.expanded = String(expanded);
        toggle.setAttribute('aria-expanded', String(expanded));
    };

    const restoreState = () => {
        const savedState = rememberState ? readPreference(storageKey()) : null;
        const initial = desktop.matches ? sidebar.dataset.initialDesktop : sidebar.dataset.initialTablet;
        applyState(savedState === 'true' || (savedState !== 'false' && initial === 'expanded'));
    };

    if (toggle) {
        const duration = Number(sidebar.dataset.animationMs);
        let animationTimer;
        toggle.addEventListener('click', () => {
            const expanded = sidebar.dataset.expanded !== 'true';
            const collapsedDisplay = desktop.matches ? sidebar.dataset.collapsedDisplayDesktop : sidebar.dataset.collapsedDisplayTablet;
            if (duration > 0 && collapsedDisplay === 'compact') {
                sidebar.style.setProperty('--canvas-sidebar-animation', `${duration}ms`);
                sidebar.classList.add('canvas-sidebar-animating');
                clearTimeout(animationTimer);
                animationTimer = setTimeout(() => sidebar.classList.remove('canvas-sidebar-animating'), duration);
            }
            applyState(expanded);
            if (rememberState) savePreference(storageKey(), expanded);
        });
    }

    const hasStickySearch = sidebar.querySelector('.canvas-sidebar-search-sticky') !== null;
    const headerSearch = document.querySelector('[data-canvas-header-search]');
    const sidebarSearch = sidebar.querySelector('[data-canvas-sidebar-search]');
    const search = headerSearch?.firstElementChild;
    let scrollOffsetObserver;

    const updateScrollOffsetObservation = (device, usesOffcanvas, deviceHidden) => {
        const scrollMode = device === 'desktop' ? sidebar.dataset.scrollModeDesktop : sidebar.dataset.scrollModeTablet;
        const needsOffset = device !== 'mobile' && !usesOffcanvas && !deviceHidden
            && (scrollMode === 'fixed' || hasStickySearch);

        if (!needsOffset) {
            if (scrollOffsetObserver) {
                scrollOffsetObserver.disconnect();
                scrollOffsetObserver = undefined;
                sidebar.style.removeProperty('--canvas-info-height');
            }
            return;
        }
        if (scrollOffsetObserver) return;

        const infoBar = document.getElementById('rowaworld-canvas-sticky-info');
        scrollOffsetObserver = new ResizeObserver(([entry]) => {
            const height = entry.borderBoxSize?.[0]?.blockSize ?? infoBar.offsetHeight;
            sidebar.style.setProperty('--canvas-info-height', Math.round(height) + 'px');
        });
        scrollOffsetObserver.observe(infoBar, { box: 'border-box' });
    };

    let recoverFocusAfterResize = false;
    const applyDeviceMode = () => {
        const active = document.activeElement;
        const device = desktop.matches ? 'desktop' : tablet.matches ? 'tablet' : 'mobile';
        const right = sidebar.getAttribute(`data-variant-sidebar-${device}`) === 'right';
        sidebar.classList.toggle('offcanvas-end', right);
        sidebar.classList.toggle('border-start', right);
        sidebar.classList.toggle('offcanvas-start', !right);
        sidebar.classList.toggle('border-end', !right);
        const usesOffcanvas = !tablet.matches
            ? sidebar.dataset.mobileMode === 'offcanvas'
            : (desktop.matches ? sidebar.dataset.offcanvasDesktop : sidebar.dataset.offcanvasTablet) === 'true';
        const deviceHidden = sidebar.closest('#dokuwiki__top').hasAttribute(`data-sidebar-hidden-${device}`);
        const focusMovesToOpener = usesOffcanvas && !deviceHidden && !sidebar.classList.contains('offcanvas')
            && (active === toggle || sidebar.contains(active));
        if (deviceHidden || !usesOffcanvas) {
            if (sidebar.getAttribute('aria-modal') === 'true'
                && (sidebar.contains(active) || active === offcanvasToggle || active === document.body)) {
                recoverFocusAfterResize = true;
            }
            bootstrap.Offcanvas.getInstance(sidebar)?.hide();
        }
        sidebar.classList.toggle('offcanvas', usesOffcanvas);
        sidebar.classList.toggle('canvas-sidebar-mobile-inline', !tablet.matches && !usesOffcanvas);
        sidebar.classList.remove('canvas-sidebar-pending', 'canvas-sidebar-animating');
        offcanvasToggle.hidden = !usesOffcanvas;
        if (toggle) {
            restoreState();
            toggle.hidden = !tablet.matches || usesOffcanvas;
        }
        if (search && sidebarSearch) {
            const destination = deviceHidden ? headerSearch : sidebarSearch;
            if (search.parentElement !== destination) {
                destination.append(search);
                headerSearch.hidden = !deviceHidden;
                sidebarSearch.hidden = deviceHidden;
                if (search.contains(active) && active.getClientRects().length
                    && getComputedStyle(active).visibility === 'visible') {
                    active.focus({ preventScroll: true });
                }
            }
        }
        updateScrollOffsetObservation(device, usesOffcanvas, deviceHidden);
        if (focusMovesToOpener) offcanvasToggle.focus({ preventScroll: true });
    };
    tablet.addEventListener('change', applyDeviceMode);
    desktop.addEventListener('change', applyDeviceMode);
    applyDeviceMode();

    sidebar.addEventListener('shown.bs.offcanvas', () => offcanvasToggle.setAttribute('aria-expanded', 'true'));
    sidebar.addEventListener('hidden.bs.offcanvas', () => {
        offcanvasToggle.setAttribute('aria-expanded', 'false');
        if (!recoverFocusAfterResize) return;
        recoverFocusAfterResize = false;
        const active = document.activeElement;
        if (active !== document.body && active.getClientRects().length && getComputedStyle(active).visibility === 'visible') return;
        const target = toggle?.getClientRects().length ? toggle : document.getElementById('dokuwiki__content');
        target?.focus({ preventScroll: true });
    });

    sidebar.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab' || event.defaultPrevented || sidebar.getAttribute('aria-modal') !== 'true') return;

        const tabbable = Array.from(sidebar.querySelectorAll('a[href], button, input, select, textarea, summary, [tabindex]'))
            .filter((element) => element.tabIndex >= 0 && !element.matches(':disabled')
                && !element.closest('[inert], details:not([open]) > :not(summary)') && element.getClientRects().length > 0
                && getComputedStyle(element).visibility === 'visible')
            .sort((left, right) => (left.tabIndex || Number.MAX_SAFE_INTEGER) - (right.tabIndex || Number.MAX_SAFE_INTEGER));
        const first = tabbable[0];
        const last = tabbable.at(-1);
        const active = document.activeElement;
        if (!first || (event.shiftKey ? active === first || active === sidebar : active === last)) {
            event.preventDefault();
            (event.shiftKey ? last : first)?.focus();
        }
    });

    const widthControl = sidebar.querySelector('#canvas-sidebar-width');
    if (widthControl) {
        const output = sidebar.querySelector('#canvas-sidebar-width-value');
        widthControl.addEventListener('input', () => {
            sidebar.style.setProperty('--canvas-user-width', `${widthControl.value}px`);
            output.value = `${widthControl.value} px`;
        });
        widthControl.closest('.canvas-sidebar-resize').hidden = false;
    }

    for (const group of sidebar.querySelectorAll('details[data-tool-group]')) {
        const key = storagePrefix + 'tools.' + group.dataset.toolGroup;
        group.open = readPreference(key) === 'true';
        group.addEventListener('toggle', () => savePreference(key, group.open));
    }

    for (const button of sidebar.querySelectorAll('[data-canvas-print-page]')) {
        button.hidden = false;
        button.addEventListener('click', () => window.print());
    }

    if (sidebar.dataset.offcanvasCloseLink === 'true') {
        sidebar.addEventListener('click', (event) => {
            if (!sidebar.classList.contains('show') || event.button !== 0 || event.defaultPrevented
                || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const link = event.target.closest('a[href]');
            if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')
                || !['http:', 'https:'].includes(link.protocol)) return;
            bootstrap.Offcanvas.getInstance(sidebar)?.hide();
        });
    }
})();
