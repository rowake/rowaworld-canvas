const toolsForm = document.querySelector('[data-tools-form]');
if (toolsForm) {
    const preview = toolsForm.querySelector('[data-tools-preview]');
    const device = preview.querySelector('[data-tools-preview-device]');
    const groups = preview.querySelector('[data-tools-preview-groups]');
    const empty = preview.querySelector('[data-tools-preview-empty]');
    const error = preview.querySelector('[data-tools-preview-error]');
    const reset = toolsForm.querySelector('[data-tools-reset]');
    const fields = toolsForm.querySelectorAll('[data-tools-default]:enabled');
    let timer;
    let request;

    const update = async () => {
        const body = new URLSearchParams({
            call: 'plugin_rowaworldcanvasadmin_tools',
            sectok: toolsForm.elements.namedItem('sectok').value,
            id: toolsForm.dataset.toolsPage,
            device: device.value,
        });
        for (const field of fields) {
            body.set(field.name, field.type === 'checkbox' ? String(Number(field.checked)) : field.value);
        }
        const controller = new AbortController();
        request = controller;
        groups.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(toolsForm.dataset.toolsEndpoint, {
                method: 'POST',
                body,
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('Navigation tool preview unavailable');
            const html = await response.text();
            if (request !== controller || controller.signal.aborted) return;
            groups.innerHTML = html;
            empty.hidden = groups.childElementCount > 0;
            error.hidden = true;
        } catch {
            if (!controller.signal.aborted) error.hidden = false;
        } finally {
            if (request === controller) groups.removeAttribute('aria-busy');
        }
    };

    const schedule = () => {
        request?.abort();
        clearTimeout(timer);
        timer = setTimeout(update, 250);
    };

    for (const field of fields) field.addEventListener('input', schedule);
    device.addEventListener('change', schedule);
    reset?.addEventListener('click', () => {
        for (const field of fields) {
            if (field.type === 'checkbox') field.checked = field.dataset.toolsDefault === '1';
            else field.value = field.dataset.toolsDefault;
        }
        schedule();
    });
    preview.hidden = false;
    if (reset) reset.hidden = false;
    update();
}
