(() => {
    const field = document.getElementById('canvas-sidebar-module-order');
    const visibility = document.getElementById('canvas-sidebar-hidden-modules');
    const dividers = document.getElementById('canvas-sidebar-module-dividers');
    const list = document.getElementById('canvas-sidebar-module-list');
    const preview = document.getElementById('canvas-sidebar-module-preview');
    if (!field || !visibility || !dividers || !list || !preview) return;
    const previewList = preview.querySelector('[data-module-preview-list]');
    const previewEmpty = preview.querySelector('[data-module-preview-empty]');
    const previewDevice = preview.querySelector('[data-module-preview-device]');

    const rows = new Map(Array.from(list.children, (row) => [row.dataset.module, row]));
    const modules = Array.from(rows).filter(([, row]) => !row.querySelector('[data-assigned-module]'));
    let dragged;

    function updateButtons() {
        if (field.disabled) return;
        for (const row of list.children) {
            row.querySelector('[data-module-move="up"]').disabled = !row.previousElementSibling;
            row.querySelector('[data-module-move="down"]').disabled = !row.nextElementSibling;
        }
    }

    function saveOrder() {
        field.value = Array.from(list.children, (row) => row.dataset.module).join(',');
        updateButtons();
        renderPreview();
    }

    function previewIcon(row) {
        const source = row.querySelector('[data-module-icon]').selectedOptions[0]?.dataset.iconSrc;
        if (!source) return null;
        const icon = document.createElement('img');
        icon.src = source;
        icon.alt = '';
        icon.width = 16;
        icon.height = 16;
        icon.className = 'me-2';
        return icon;
    }

    function renderPreview() {
        const items = [];
        for (const row of list.children) {
            if (!row.querySelector('[data-module-visible]').checked) continue;
            const menu = row.querySelector('[data-assigned-module]');
            if (menu) {
                if (menu.dataset.assignedModule !== 'active' || !menu.dataset.visibleDevices.split(' ').includes(previewDevice.value)) continue;
            } else if (row.querySelector(`[data-module-device="${previewDevice.value}"]`).value !== '1') {
                continue;
            }
            const item = document.createElement('li');
            item.classList.add(`pt-${row.querySelector('[data-module-spacing]').value}`);
            const label = row.querySelector('[data-module-title]').value.trim()
                || row.querySelector('[data-module-label]').textContent;
            const icon = previewIcon(row);
            if (row.querySelector('[data-module-collapsible]')?.value === '1') {
                const details = document.createElement('details');
                const summary = document.createElement('summary');
                const content = document.createElement('span');
                summary.textContent = label;
                if (icon) summary.prepend(icon);
                content.textContent = previewList.dataset.contentLabel;
                details.open = true;
                details.append(summary, content);
                item.append(details);
            } else {
                item.textContent = label;
                if (icon) item.prepend(icon);
            }
            if (row.querySelector('[data-module-divider]').checked) {
                item.prepend(document.createElement('hr'));
            }
            items.push(item);
        }
        previewList.replaceChildren(...items);
        previewEmpty.hidden = items.length > 0;
    }

    for (const [, row] of modules) {
        for (const select of row.querySelectorAll('[data-module-device]')) {
            select.addEventListener('change', renderPreview);
        }
    }

    function updateModuleSelection(input, selector, selected) {
        const unlisted = input.value.toLowerCase().split(/[,\s]+/).filter((key) => key && !rows.has(key));
        const configured = Array.from(rows, ([key, row]) => row.querySelector(selector).checked === selected ? key : '')
            .filter(Boolean);
        input.value = [...unlisted, ...configured].join(',');
        renderPreview();
    }

    for (const row of rows.values()) {
        row.querySelector('[data-module-collapsible]')?.addEventListener('change', renderPreview);
        row.querySelector('[data-module-icon]').addEventListener('change', renderPreview);
        row.querySelector('[data-module-title]').addEventListener('input', renderPreview);
        row.querySelector('[data-module-spacing]').addEventListener('change', renderPreview);
        const checkbox = row.querySelector('[data-module-visible]');
        if (!visibility.disabled) {
            checkbox.disabled = false;
            checkbox.addEventListener('change', () => {
                updateModuleSelection(visibility, '[data-module-visible]', false);
            });
        }
        const divider = row.querySelector('[data-module-divider]');
        if (!dividers.disabled) {
            divider.disabled = false;
            divider.addEventListener('change', () => {
                updateModuleSelection(dividers, '[data-module-divider]', true);
            });
        }
    }

    for (const row of rows.values()) {
        if (field.disabled) continue;
        row.draggable = true;
        for (const button of row.querySelectorAll('[data-module-move]')) {
            button.classList.remove('d-none');
            button.addEventListener('click', () => {
                if (button.dataset.moduleMove === 'up') row.previousElementSibling?.before(row);
                else row.nextElementSibling?.after(row);
                saveOrder();
                const focus = button.disabled ? row.querySelector('[data-module-move]:enabled') : button;
                focus?.focus();
            });
        }
        row.addEventListener('dragstart', (event) => {
            dragged = row;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', row.dataset.module);
        });
        row.addEventListener('dragend', () => { dragged = null; });
        row.addEventListener('dragover', (event) => {
            if (!dragged || dragged === row) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
        });
        row.addEventListener('drop', (event) => {
            if (!dragged || dragged === row) return;
            event.preventDefault();
            const rect = row.getBoundingClientRect();
            if (event.clientY < rect.top + rect.height / 2) row.before(dragged);
            else row.after(dragged);
            dragged = null;
            saveOrder();
        });
    }

    document.getElementById('canvas-sidebar-defaults')?.addEventListener('click', () => {
        const resetAssignedModules = document.getElementById('canvas-sidebar-reset-assigned-modules');
        if (resetAssignedModules) resetAssignedModules.value = '1';
        if (!field.disabled) {
            for (const key of field.dataset.defaultOrder.split(',')) list.append(rows.get(key));
            field.value = field.dataset.defaultValue;
        }
        if (!visibility.disabled) {
            visibility.value = visibility.dataset.defaultValue;
            const hidden = visibility.dataset.defaultValue.toLowerCase().split(/[,\s]+/);
            for (const [key, row] of rows) row.querySelector('[data-module-visible]').checked = !hidden.includes(key);
        }
        if (!dividers.disabled) {
            dividers.value = dividers.dataset.defaultValue;
            const selected = dividers.value.toLowerCase().split(/[,\s]+/);
            for (const [key, row] of rows) row.querySelector('[data-module-divider]').checked = selected.includes(key);
        }
        for (const row of rows.values()) {
            for (const select of row.querySelectorAll('select[data-default-value]:enabled')) {
                select.value = select.dataset.defaultValue;
            }
            if (row.querySelector('[data-assigned-module]')) {
                for (const input of row.querySelectorAll('input[type="text"][data-default-value]:enabled')) {
                    input.value = input.dataset.defaultValue;
                }
            }
        }
        updateButtons();
        renderPreview();
    });
    previewDevice.addEventListener('change', renderPreview);
    updateButtons();
    renderPreview();
    preview.hidden = false;
})();
