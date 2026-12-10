const tocSettings = document.querySelector('[data-toc-settings]');
if (tocSettings) {
    const preview = tocSettings.querySelector('[data-toc-preview]');
    const device = preview.querySelector('[data-toc-preview-device]');
    const layout = preview.querySelector('[data-toc-preview-layout]');
    const empty = preview.querySelector('[data-toc-preview-empty]');
    const widget = preview.querySelector('[data-toc-preview-widget]');
    const toggle = widget.querySelector('[data-toc-preview-toggle]');
    const list = widget.querySelector('[data-toc-preview-list]');
    const sticky = preview.querySelector('[data-toc-preview-sticky]');
    const smooth = preview.querySelector('[data-toc-preview-smooth]');
    const reset = tocSettings.querySelector('[data-toc-reset]');
    const field = (name) => tocSettings.elements.namedItem(`canvas_toc[toc_${name}]`);
    const initial = tocSettings.dataset.tocOverlayState;
    let previewOpen = false;
    let remembered = false;
    let lastMode;

    const update = () => {
        const visible = tocSettings.dataset.tocEnabled === '1' && field(`visible_${device.value}`).checked;
        const sidebar = tocSettings.getAttribute(`data-toc-sidebar-${device.value}`) === '1';
        const devicePosition = field(`position_${device.value}`).value;
        const chosen = devicePosition === 'inherit' ? field('position').value : devicePosition;
        const mode = chosen === 'sidebar' && !sidebar ? 'overlay' : chosen;
        const state = `${mode}:${initial}`;
        if (state !== lastMode) {
            previewOpen = initial === 'open' || (initial === 'remember' && remembered);
            lastMode = state;
        }

        const target = preview.querySelector(`[data-toc-preview-position="${mode}"]`);
        if (widget.parentElement !== target) target.append(widget);
        const overlay = mode === 'overlay';
        layout.hidden = !visible;
        empty.hidden = visible;
        toggle.hidden = !overlay;
        list.hidden = overlay && !previewOpen;
        toggle.setAttribute('aria-expanded', String(previewOpen));
        list.firstElementChild.classList.toggle('fw-bold', tocSettings.dataset.tocHighlightActive === '1');
        sticky.hidden = !visible || mode !== 'content' || tocSettings.dataset.tocContentSticky !== '1';
        smooth.hidden = !visible || tocSettings.dataset.tocSmoothScroll !== '1';
    };

    toggle.addEventListener('click', () => {
        previewOpen = !previewOpen;
        if (initial === 'remember') remembered = previewOpen;
        update();
    });
    tocSettings.addEventListener('change', update);
    reset?.addEventListener('click', () => {
        for (const input of tocSettings.querySelectorAll('[data-toc-default]:enabled')) {
            if (input.type === 'checkbox') input.checked = input.dataset.tocDefault === '1';
            else input.value = input.dataset.tocDefault;
        }
        lastMode = undefined;
        update();
    });
    update();
    preview.hidden = false;
    if (reset) reset.hidden = false;
}
