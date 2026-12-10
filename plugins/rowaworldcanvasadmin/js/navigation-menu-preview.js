document.querySelectorAll('[data-navigation-preview]').forEach((preview) => {
    const savedEntries = new Map(Array.from(preview.querySelectorAll('[data-preview-entry]'), (entry) => [
        entry.dataset.previewEntry, entry
    ]));
    const draft = preview.querySelector('[data-preview-new]');
    const empty = preview.querySelector('[data-preview-empty]');
    const root = preview.querySelector('[data-preview-links]');

    for (const field of preview.parentElement.querySelectorAll('[data-navigation-preview-label]')) {
        const id = field.form.elements.namedItem('canvas_navigation[entry_id]');
        const entry = id ? savedEntries.get(id.value) : draft;
        if (!entry) continue;

        const iconField = field.form.querySelector('[data-navigation-preview-icon]');
        const parentField = field.form.querySelector('[data-navigation-preview-parent]');
        const icon = entry.querySelector('[data-preview-icon]');
        const text = entry.querySelector('[data-preview-label]');
        const update = () => {
            const label = field.value.trim();
            const iconUrl = iconField.selectedOptions[0].dataset.iconSrc;
            text.textContent = label;
            icon.hidden = iconUrl === '';
            if (iconUrl) icon.src = iconUrl;
            else icon.removeAttribute('src');
            entry.hidden = label === '';
            empty.hidden = Boolean(root.querySelector(':scope > li:not([hidden])'));
        };
        field.addEventListener('input', update);
        iconField.addEventListener('change', update);
        parentField.addEventListener('change', () => {
            const parent = savedEntries.get(parentField.value);
            if (parent && entry.contains(parent)) return;
            let list = root;
            if (parent) {
                list = parent.querySelector(':scope > [data-preview-children]');
                if (!list) {
                    list = document.createElement('ul');
                    list.className = 'list-unstyled ps-3 mb-0';
                    list.setAttribute('data-preview-children', '');
                    parent.append(list);
                }
            }
            if (entry.parentElement !== list) list.append(entry);
            update();
        });
    }

    preview.hidden = false;
});
