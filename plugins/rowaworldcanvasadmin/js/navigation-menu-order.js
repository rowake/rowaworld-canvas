document.querySelectorAll('[data-menu-sortable]').forEach((list) => {
    const control = list.previousElementSibling;
    const draft = control?.matches('[data-footer-widget-order]');
    const form = control?.matches('[data-menu-drop-form]') ? control : null;
    if (!draft && !form) return;

    const dropSource = form?.querySelector('[data-drop-source]');
    const dropTarget = form?.querySelector('[data-drop-target]');
    const dropPosition = form?.querySelector('[data-drop-position]');
    let saving = false;

    for (const handle of list.querySelectorAll('[data-menu-drag-handle]')) {
        if (handle.closest('[data-menu-entry]')?.parentElement !== list) continue;
        handle.style.cursor = 'grab';
        handle.style.touchAction = 'none';
        handle.classList.replace('d-none', 'd-inline-block');

        handle.addEventListener('pointerdown', (event) => {
            if (saving || !event.isPrimary || event.button !== 0) return;
            event.preventDefault();
            handle.setPointerCapture(event.pointerId);
        });

        handle.addEventListener('pointerup', (event) => {
            if (saving || !handle.hasPointerCapture(event.pointerId)) return;
            const source = handle.closest('[data-menu-entry]');
            const target = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-menu-entry]');
            if (!target || target === source || target.parentElement !== list) return;

            const bounds = target.getBoundingClientRect();
            const before = event.clientY < bounds.top + bounds.height / 2;
            if ((before ? target.previousElementSibling : target.nextElementSibling) === source) return;

            if (draft) {
                if (before) target.before(source);
                else target.after(source);
                list.dispatchEvent(new Event('canvas-widget-order'));
                return;
            }

            dropSource.value = source.dataset.menuEntry;
            dropTarget.value = target.dataset.menuEntry;
            dropPosition.value = before ? 'before' : 'after';
            saving = true;
            form.requestSubmit();
        });
    }
});
