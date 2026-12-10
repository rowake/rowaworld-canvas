(() => {
    const form = document.getElementById('canvas-sidebar-form');
    const defaults = document.getElementById('canvas-sidebar-defaults');
    const preview = document.getElementById('canvas-sidebar-preview');
    const scrollPreview = document.getElementById('canvas-sidebar-scroll-preview');
    if (!form || !preview || !scrollPreview) return;

    form.addEventListener('invalid', (event) => {
        const section = event.target.closest('details.canvas-settings-section');
        if (section) section.open = true;
    }, true);

    const field = (key) => form.elements.namedItem(`canvas_sidebar[sidebar_${key}]`);
    const value = (key) => field(key).value;
    const enabled = () => value('enabled') === '1';

    function numberOrDefault(key) {
        const input = field(key);
        const width = Number(input.value);
        return Number.isInteger(width) && width >= Number(input.min) && width <= Number(input.max)
            ? width : Number(input.dataset.defaultValue);
    }

    function previewWidth(example, expanded, limit) {
        const key = expanded ? 'width_expanded' : 'width_collapsed';
        const width = numberOrDefault(key);
        const minimum = numberOrDefault(`${key}_min`);
        const maximum = numberOrDefault(`${key}_max`);
        const pixels = minimum <= maximum ? Math.max(minimum, Math.min(maximum, width)) : width;
        return `${Math.min(limit, pixels / Number(example.dataset.previewWidth) * 100)}%`;
    }

    function placePreview(panel, content, floating, offset) {
        const right = value('position') === 'right';
        panel.classList.toggle('order-last', !floating && right);
        panel.classList.toggle('start-0', floating && !right);
        panel.classList.toggle('end-0', floating && right);
        content.style.marginLeft = right ? '' : offset;
        content.style.marginRight = right ? offset : '';
    }
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const scrollDevice = document.getElementById('canvas-sidebar-scroll-device');
    const scrollViewport = scrollPreview.querySelector('[data-sidebar-scroll-viewport]');
    const scrollPanel = scrollPreview.querySelector('[data-sidebar-scroll-panel]');
    const scrollSearch = scrollPreview.querySelector('[data-sidebar-scroll-search]');
    const mobile = preview.querySelector('[data-sidebar-mobile-preview]');
    const mobileOpener = mobile.querySelector('[data-mobile-open]');
    const mobileOutside = mobile.querySelector('[data-mobile-outside]');
    const mobilePanel = mobile.querySelector('#canvas-preview-mobile-panel');
    const mobileContent = mobile.querySelector('[data-mobile-content]');
    const mobileClose = mobile.querySelector('[data-mobile-close]');
    const mobileLink = mobile.querySelector('[data-mobile-link]');
    const mobileInlineLabel = mobile.querySelector('[data-mobile-inline-label]');
    const scrollToggle = scrollPreview.querySelector('[data-sidebar-scroll-toggle]');
    const fixedControls = scrollPreview.querySelector('[data-sidebar-scroll-fixed-controls]');
    const movingControls = scrollPreview.querySelector('[data-sidebar-scroll-moving-controls]');
    const examples = Array.from(preview.querySelectorAll('[data-sidebar-device]'), (example) => {
        const toggle = example.querySelector('[data-sidebar-toggle]');
        const panel = example.querySelector('[data-sidebar-panel]');
        const content = example.querySelector('[data-sidebar-content]');
        const panelLabel = panel.querySelector('[data-sidebar-panel-label]');
        const icon = toggle.querySelector('[data-sidebar-icon]');
        const label = toggle.querySelector('[data-sidebar-label]');
        let expanded;

        function render(animate) {
            const duration = Math.min(1000, Math.max(0, Number(value('animation_ms')) || 0));
            const mode = enabled() ? value(`mode_${example.dataset.sidebarDevice}`) : 'hidden';
            const offcanvas = mode === 'offcanvas';
            const compact = mode === 'compact' || value('collapsed_display') === 'compact';
            const push = value('offcanvas_effect') === 'push';
            let width = '0';
            if (mode !== 'hidden' && (expanded || (!offcanvas && compact))) {
                width = previewWidth(example, expanded, offcanvas ? (push ? 60 : 100) : 45);
            }
            panel.style.transition = animate && !offcanvas && compact && !reducedMotion.matches ? `width ${duration}ms ease` : '';
            panel.style.width = width;
            panel.classList.toggle('position-absolute', offcanvas);
            panel.classList.toggle('h-100', offcanvas);
            placePreview(panel, content, offcanvas, offcanvas && expanded && push ? width : '');
            panelLabel.hidden = !expanded;
            toggle.setAttribute('aria-expanded', String(expanded));
        }

        toggle.addEventListener('click', () => {
            expanded = !expanded;
            render(true);
        });

        return () => {
            const device = example.dataset.sidebarDevice;
            const mode = enabled() ? value(`mode_${device}`) : 'hidden';
            expanded = (mode === 'inherit' ? value(`initial_${device}`) : mode) === 'expanded';
            const position = value('toggle_position');
            toggle.classList.toggle('order-first', position === 'start');
            toggle.classList.toggle('order-last', position === 'end');
            toggle.classList.toggle('d-none', mode === 'hidden' || (mode !== 'offcanvas' && value('allow_toggle') !== '1'));
            icon.hidden = value('toggle_display') === 'text';
            label.hidden = value('toggle_display') === 'icon';
            toggle.dataset.canvasTooltip = value('toggle_tooltip') === '1' ? label.textContent.trim() : '';
            render(false);
        };
    });

    function updatePreview() {
        scrollPreview.hidden = !enabled();
        for (const update of examples) update();
        renderMobile(false);
    }

    function renderMobile(open) {
        const mode = enabled() ? value('mode_mobile') : 'hidden';
        const inline = mode === 'expanded' || mode === 'compact';
        const push = value('offcanvas_effect') === 'push';
        const limit = mode === 'compact' ? 45 : inline || push ? 60 : 100;
        const width = previewWidth(mobile, mode !== 'compact', limit);
        mobileOpener.classList.toggle('d-none', inline || mode === 'hidden');
        mobileOpener.dataset.canvasTooltip = value('toggle_tooltip') === '1' ? mobileOpener.textContent.trim() : '';
        mobileClose.classList.toggle('d-none', inline);
        mobileLink.classList.toggle('d-none', inline);
        mobileInlineLabel.hidden = !inline;
        mobileOpener.setAttribute('aria-expanded', String(open));
        mobilePanel.hidden = !open && !inline;
        mobilePanel.style.width = width;
        mobileOutside.hidden = !open;
        placePreview(mobilePanel, mobileContent, true, inline || (open && push) ? width : '');
    }

    function closeMobile() {
        renderMobile(false);
        mobileOpener.focus();
    }

    mobileOpener.addEventListener('click', () => {
        if (!mobilePanel.hidden) {
            closeMobile();
            return;
        }
        renderMobile(true);
        mobileClose.focus();
    });
    mobileClose.addEventListener('click', closeMobile);
    mobileOutside.addEventListener('click', () => {
        if (value('offcanvas_close_outside') === '1') closeMobile();
    });
    mobileLink.addEventListener('click', () => {
        if (value('offcanvas_close_link') === '1') closeMobile();
    });
    mobile.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileOpener.getAttribute('aria-expanded') === 'true') closeMobile();
    });

    function updateScrollPreview() {
        const override = value(`scroll_mode_${scrollDevice.value}`);
        const fixed = (override === 'inherit' ? value('scroll_mode') : override) === 'fixed';
        const fitHeight = fixed && value('scroll_fit_height') === '1';
        const keepSearch = value('scroll_keep_search') === '1';
        const keepToggle = value('scroll_keep_toggle') === '1';
        scrollToggle.classList.toggle('d-none', value('allow_toggle') !== '1');
        (keepToggle ? fixedControls : movingControls).append(scrollToggle);
        scrollSearch.classList.toggle('position-sticky', keepSearch);
        scrollSearch.classList.toggle('top-0', keepSearch);
        scrollPanel.classList.toggle('position-sticky', fixed);
        scrollPanel.classList.toggle('top-0', fixed);
        scrollPanel.classList.toggle('overflow-auto', fitHeight);
        scrollPanel.style.maxHeight = fitHeight ? `${scrollViewport.clientHeight}px` : '';
        scrollPanel.style.overscrollBehaviorY = fitHeight ? 'contain' : '';
        if (fitHeight) {
            scrollPanel.setAttribute('tabindex', '0');
            scrollPanel.setAttribute('role', 'region');
        } else {
            scrollPanel.removeAttribute('tabindex');
            scrollPanel.removeAttribute('role');
        }
        scrollPanel.scrollTop = 0;
        scrollViewport.scrollTop = 0;
    }

    defaults?.addEventListener('click', () => {
        for (const field of form.querySelectorAll('[data-default-value]:enabled')) {
            field.value = field.dataset.defaultValue;
        }
        updatePreview();
        updateScrollPreview();
    });
    if (defaults) defaults.hidden = false;
    form.addEventListener('input', (event) => {
        if (event.target === scrollDevice || event.target.name?.startsWith('canvas_sidebar[sidebar_scroll_')) updateScrollPreview();
        else {
            updatePreview();
            if (event.target === field('enabled') || event.target === field('allow_toggle')) updateScrollPreview();
        }
    });
    updatePreview();
    preview.hidden = false;
    updateScrollPreview();
})();
