const breadcrumbForm = document.querySelector('[data-breadcrumb-form]');
if (breadcrumbForm) {
    const preview = breadcrumbForm.querySelector('[data-breadcrumb-preview]');
    const device = preview.querySelector('[data-breadcrumb-device]');
    const strip = preview.querySelector('[data-breadcrumb-preview-strip]');
    const path = strip.querySelector('[data-breadcrumb-preview-path]');
    const history = strip.querySelector('[data-breadcrumb-preview-history]');
    const scrollWindow = preview.querySelector('[data-breadcrumb-preview-window]');
    const empty = preview.querySelector('[data-breadcrumb-preview-empty]');
    const reset = breadcrumbForm.querySelector('[data-breadcrumb-reset]');
    const field = (name) => breadcrumbForm.elements.namedItem(`canvas_breadcrumb[breadcrumb_${name}]`);
    const saved = JSON.parse(breadcrumbForm.dataset.breadcrumbSaved);
    const enabled = (name) => field(name)?.checked ?? saved[`breadcrumb_${name}`] === '1';
    const value = (name) => field(name)?.value ?? saved[`breadcrumb_${name}`];
    const historyCount = breadcrumbForm.elements.namedItem('canvas_breadcrumb_native[breadcrumbs]');
    const historyUnavailable = preview.querySelector('[data-breadcrumb-history-unavailable]');

    const update = () => {
        const visible = enabled(`visible_${device.value}`);
        const historyAvailable = historyCount
            ? historyCount.validity.valid && historyCount.valueAsNumber > 0
            : breadcrumbForm.dataset.historyAvailable === '1';
        path.hidden = !enabled('path');
        history.hidden = !enabled('history') || !historyAvailable;
        historyUnavailable.hidden = !enabled('history') || historyAvailable;
        history.classList.toggle('mt-1', !path.hidden);
        scrollWindow.hidden = !visible || (path.hidden && history.hidden);
        empty.hidden = !scrollWindow.hidden;

        strip.dataset.separator = value('separator');
        strip.classList.toggle('canvas-breadcrumbs-compact', enabled('compact'));
        strip.toggleAttribute('data-sticky', enabled('sticky'));

        const home = value('home_display');
        for (const icon of strip.querySelectorAll('[data-breadcrumb-preview-icon]')) icon.hidden = home === 'text';
        for (const label of strip.querySelectorAll('[data-breadcrumb-preview-home]')) {
            label.classList.toggle('visually-hidden', home === 'icon');
        }
        for (const current of strip.querySelectorAll('[data-breadcrumb-preview-current]')) {
            current.hidden = !enabled('show_current');
        }
    };

    breadcrumbForm.addEventListener('change', update);
    historyCount?.addEventListener('input', update);
    reset?.addEventListener('click', () => {
        for (const input of breadcrumbForm.querySelectorAll('[data-breadcrumb-default]:enabled')) {
            if (input.type === 'checkbox') input.checked = input.dataset.breadcrumbDefault === '1';
            else input.value = input.dataset.breadcrumbDefault;
        }
        update();
    });
    update();
    preview.hidden = false;
    if (reset) reset.hidden = false;
}
