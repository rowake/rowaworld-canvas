const sitemapForm = document.querySelector('[data-sitemap-form]');
if (sitemapForm) {
    const preview = sitemapForm.querySelector('[data-sitemap-preview]');
    const tree = preview?.querySelector('[data-sitemap-preview-tree]');
    const error = preview?.querySelector('[data-sitemap-preview-error]');
    const reset = sitemapForm.querySelector('[data-sitemap-reset]');
    const editableFields = sitemapForm.querySelectorAll('[data-sitemap-default]:enabled');
    let idx = '';
    let timer;
    let request;

    const updatePreview = async () => {
        if (!tree) return;
        const body = new URLSearchParams({
            call: 'plugin_rowaworldcanvasadmin_sitemap',
            sectok: sitemapForm.elements.namedItem('sectok').value,
            id: sitemapForm.dataset.sitemapPage,
            idx,
        });
        for (const input of editableFields) {
            if (!input.validity.valid) return;
            body.set(input.name, input.type === 'checkbox' ? String(Number(input.checked)) : input.value);
        }
        const controller = new AbortController();
        request = controller;
        tree.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(sitemapForm.dataset.sitemapEndpoint, {
                method: 'POST',
                body,
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Sitemap preview unavailable');
            const html = await response.text();
            if (request !== controller || controller.signal.aborted) return;
            tree.innerHTML = html;
            error.hidden = true;
        } catch {
            if (!controller.signal.aborted) error.hidden = false;
        } finally {
            if (request === controller) tree.removeAttribute('aria-busy');
        }
    };

    const schedulePreview = () => {
        request?.abort();
        clearTimeout(timer);
        timer = setTimeout(updatePreview, 250);
    };

    reset?.addEventListener('click', () => {
        for (const input of editableFields) {
            if (input.type === 'checkbox') input.checked = input.dataset.sitemapDefault === '1';
            else input.value = input.dataset.sitemapDefault;
        }
        idx = '';
        schedulePreview();
    });

    if (preview) {
        preview.hidden = false;
        for (const input of editableFields) input.addEventListener('input', schedulePreview);
        tree.addEventListener('click', (event) => {
            const link = event.target.closest('a');
            if (!link) return;
            event.preventDefault();
            if (!link.classList.contains('idx_dir')) return;
            idx = new URL(link.href).searchParams.get('idx') ?? ':';
            schedulePreview();
        });
        updatePreview();
    }
    if (reset) reset.hidden = false;
}
