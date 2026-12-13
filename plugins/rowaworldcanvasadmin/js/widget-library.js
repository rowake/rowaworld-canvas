for (const library of document.querySelectorAll('[data-widget-templates]')) {
    const body = library.querySelector('tbody');
    const filter = library.querySelector('[data-widget-template-filter]');
    const empty = library.querySelector('[data-widget-template-empty]');
    const sorters = library.querySelectorAll('[data-widget-template-sort]');
    const locale = document.documentElement.lang || undefined;
    const collator = new Intl.Collator(locale, { numeric: true, sensitivity: 'base' });
    const normalize = (value) => value.normalize('NFC').trim().toLocaleLowerCase(locale);

    filter.addEventListener('input', () => {
        const query = normalize(filter.value);
        for (const row of body.rows) {
            row.hidden = !Array.from(row.cells).slice(0, 3).some(cell =>
                normalize(cell.textContent).includes(query));
        }
        empty.hidden = Array.from(body.rows).some(row => !row.hidden);
    });

    for (const button of sorters) {
        button.addEventListener('click', () => {
            const header = button.closest('th');
            const descending = header.getAttribute('aria-sort') === 'ascending';
            for (const sorter of sorters) {
                sorter.closest('th').removeAttribute('aria-sort');
                sorter.querySelector('span').textContent = '↕';
            }
            header.setAttribute('aria-sort', descending ? 'descending' : 'ascending');
            button.querySelector('span').textContent = descending ? '↓' : '↑';
            const column = Number(button.dataset.widgetTemplateSort);
            const rows = Array.from(body.rows);
            rows.sort((a, b) => (descending ? -1 : 1)
                * collator.compare(a.cells[column].textContent.trim(), b.cells[column].textContent.trim()));
            body.append(...rows);
        });
    }
}

const editor = document.querySelector('[data-widget-editor]');
if (editor && typeof HTMLDialogElement !== 'undefined') {
    const dialog = document.createElement('dialog');
    dialog.className = 'canvas-widget-dialog border rounded p-3';
    dialog.setAttribute('aria-labelledby', 'canvas-widget-editor-title');
    editor.before(dialog);
    dialog.append(editor);
    const cancel = editor.querySelector('[data-widget-editor-cancel]');
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        cancel.click();
    });
    dialog.showModal();
}
