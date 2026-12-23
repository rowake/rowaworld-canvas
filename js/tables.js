{
    const content = document.querySelector('[data-canvas-page-content]');
    const tables = content?.querySelectorAll('div.table > table.inline') ?? [];
    const locale = document.documentElement.lang || undefined;
    const collator = new Intl.Collator(locale, { numeric: true, sensitivity: 'base' });
    const decimal = new Intl.NumberFormat(locale).formatToParts(1.1).find(part => part.type === 'decimal').value;

    function sortKey(values) {
        const present = values.filter(Boolean);
        const asNumber = value => /^[+-]?\d+(?:[.,]\d+)?$/.test(value) && !value.includes(decimal === ',' ? '.' : ',')
            ? Number(value.replace(decimal, '.')) : NaN;
        if (present.length && present.every(value => Number.isFinite(asNumber(value)))) {
            return (a, b) => asNumber(a) - asNumber(b);
        }
        if (present.length && present.every(value => /^\d{4}-\d{2}-\d{2}$/.test(value))) {
            return (a, b) => a < b ? -1 : Number(a > b);
        }
        return (a, b) => collator.compare(a, b);
    }

    function enableSorting(table) {
        const headers = table.tHead?.rows[0]?.cells;
        const body = table.tBodies[0];
        if (!headers?.length || table.tHead.rows.length !== 1 || table.tBodies.length !== 1 || !body.rows.length) return;
        const rectangular = row => row.cells.length === headers.length
            && [...row.cells].every(cell => cell.colSpan === 1 && cell.rowSpan === 1);
        if (!rectangular(table.tHead.rows[0]) || ![...body.rows].every(rectangular)) return;

        let status;
        for (const [index, header] of [...headers].entries()) {
            if (header.tagName !== 'TH' || !header.textContent.trim()
                || header.querySelector('a, button, input, select, textarea, [tabindex]')) continue;
            const column = header.textContent.trim();
            if (!status) {
                status = document.createElement('span');
                status.className = 'visually-hidden';
                status.setAttribute('role', 'status');
                status.setAttribute('aria-atomic', 'true');
                status.dataset.canvasTableSortStatus = '';
                table.parentElement.before(status);
            }
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'canvas-table-sort-button';
            button.append(...header.childNodes);
            const svgNamespace = 'http://www.w3.org/2000/svg';
            const icon = document.createElementNS(svgNamespace, 'svg');
            icon.setAttribute('class', 'canvas-table-sort-icon d-print-none');
            icon.setAttribute('viewBox', '0 0 24 24');
            icon.setAttribute('aria-hidden', 'true');
            icon.setAttribute('focusable', 'false');
            for (const shape of ['M8 19V5m-4 4 4-4 4 4m4-4v14m-4-4 4 4 4-4', 'M12 20V4m-5 5 5-5 5 5']) {
                const path = document.createElementNS(svgNamespace, 'path');
                path.setAttribute('d', shape);
                icon.append(path);
            }
            button.append(icon);
            header.append(button);
            button.addEventListener('click', () => {
                const descending = header.getAttribute('aria-sort') === 'ascending';
                [...headers].forEach(cell => cell.removeAttribute('aria-sort'));
                header.setAttribute('aria-sort', descending ? 'descending' : 'ascending');
                const rows = [...body.rows].map(row => ({ row, value: row.cells[index].textContent.trim() }));
                const compare = sortKey(rows.map(entry => entry.value));
                rows.sort((a, b) => {
                    if (!a.value || !b.value) return Number(!a.value) - Number(!b.value);
                    return (descending ? -1 : 1) * compare(a.value, b.value);
                });
                body.append(...rows.map(entry => entry.row));
                const message = descending ? content.dataset.canvasTableSortDescending : content.dataset.canvasTableSortAscending;
                status.textContent = message.replace('{column}', () => column);
            });
        }
    }

    function enableFilter(table) {
        const rows = [...table.tBodies].flatMap(body => [...body.rows]);
        if (!rows.length) return;
        const wrapper = table.parentElement;
        const controls = document.createElement('div');
        controls.className = 'canvas-table-filter d-print-none mb-2';
        const label = document.createElement('label');
        label.className = 'form-label';
        const filterName = content.dataset.canvasTableFilter;
        const caption = table.caption?.textContent.trim();
        label.textContent = caption ? filterName + ' · ' + caption : filterName;
        const input = document.createElement('input');
        input.type = 'search';
        input.className = 'form-control';
        label.append(input);
        const status = document.createElement('p');
        status.className = 'mb-0';
        status.setAttribute('role', 'status');
        controls.append(label, status);
        wrapper.before(controls);
        const apply = () => {
            const query = input.value.trim().toLocaleLowerCase(locale);
            let shown = 0;
            for (const row of rows) {
                const matches = !query || [...row.cells].some(cell => cell.textContent.toLocaleLowerCase(locale).includes(query));
                row.toggleAttribute('data-canvas-table-filtered', !matches);
                if (matches) shown++;
            }
            status.textContent = shown === 0 ? content.dataset.canvasTableNoResults
                : content.dataset.canvasTableResults.replace('{shown}', shown).replace('{total}', rows.length);
        };
        input.addEventListener('input', apply);
        apply();
    }

    if (tables.length) {
        const observer = new ResizeObserver(entries => {
            for (const { target } of entries) {
                const wrapper = target.matches('table') ? target.parentElement : target;
                const table = wrapper.querySelector(':scope > table.inline');
                if (wrapper.scrollWidth > wrapper.clientWidth) {
                    wrapper.tabIndex = 0;
                    wrapper.setAttribute('role', 'region');
                    wrapper.setAttribute('aria-label', table.caption?.textContent.trim() || content.dataset.canvasTableRegion);
                } else {
                    wrapper.removeAttribute('tabindex');
                    wrapper.removeAttribute('role');
                    wrapper.removeAttribute('aria-label');
                }
            }
        });
        for (const table of tables) {
            observer.observe(table.parentElement);
            observer.observe(table);
            const options = table.parentElement.parentElement;
            // The bundled manual uses a native table and can be installed without the Wrap plugin.
            const manualCaption = {
                'canvas_handbuch:admin:benutzung:start': 'Anleitungen zum Fußbereich',
                'canvas_handbuch:de:admin:benutzung:start': 'Anleitungen zum Fußbereich',
                'canvas_handbuch:en:admin:user:start': 'Footer guides',
            }[window.JSINFO?.id];
            const manualIndex = manualCaption && table.caption?.textContent.trim() === manualCaption;
            if (manualIndex || options.matches('.wrap_canvas-table-sort')) enableSorting(table);
            if (manualIndex || options.matches('.wrap_canvas-table-filter')) enableFilter(table);
        }
    }
}
