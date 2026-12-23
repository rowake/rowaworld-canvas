(() => {
    const form = document.querySelector('[data-canvas-logo-form]');
    const controls = form?.querySelector('[data-canvas-media-logo]');
    if (!controls) return;

    const source = form.elements.canvas_element_logo;
    const media = form.elements.canvas_media_logo;
    const save = form.elements.canvas_save_element_logo;
    const picker = controls.querySelector('[data-canvas-media-logo-picker]');
    const dialog = controls.querySelector('[data-canvas-media-logo-dialog]');
    const choice = dialog.querySelector('[data-canvas-media-logo-choice]');
    const confirm = dialog.querySelector('[data-canvas-media-logo-confirm]');
    const name = controls.querySelector('[data-canvas-media-logo-id]');
    const preview = controls.querySelector('[data-canvas-media-logo-preview]');
    const error = controls.querySelector('[data-canvas-media-logo-error]');
    let valid = media.value !== '';

    function updateControls() {
        controls.hidden = source.value !== 'media';
        save.disabled = !controls.hidden && !valid;
    }

    source.addEventListener('change', updateControls);
    picker.addEventListener('click', () => {
        if (choice) choice.value = media.value;
        if (confirm) confirm.disabled = !choice.value;
        dialog.showModal();
        choice?.focus();
    });
    dialog.querySelector('[data-canvas-media-logo-cancel]').addEventListener('click', () => dialog.close());
    choice?.addEventListener('change', () => { confirm.disabled = !choice.value; });
    dialog.addEventListener('close', () => picker.focus());

    preview.addEventListener('load', () => {
        valid = true;
        preview.hidden = false;
        updateControls();
    });
    preview.addEventListener('error', () => {
        preview.hidden = true;
        error.hidden = false;
        updateControls();
    });

    confirm?.addEventListener('click', () => {
        const id = choice.value;
        if (!id) return;
        media.value = id;
        name.textContent = id;
        valid = false;
        error.hidden = true;
        preview.hidden = true;
        updateControls();

        const url = new URL(form.dataset.mediaFetch, document.baseURI);
        url.searchParams.set('media', id);
        url.searchParams.set('cache', 'recache');
        preview.src = url.href;
        dialog.close();
    });

    updateControls();
})();
