function canvasColorContrast(first, second) {
    const luminance = (hex) => {
        const [red, green, blue] = hex.slice(1).match(/../g).map((pair) => {
            const channel = parseInt(pair, 16) / 255;
            return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
        });
        return red * 0.2126 + green * 0.7152 + blue * 0.0722;
    };
    const a = luminance(first) + 0.05;
    const b = luminance(second) + 0.05;
    return Math.max(a, b) / Math.min(a, b);
}

function setupCanvasPalette(form) {
    const properties = {
        text: 'color',
        background: 'background-color',
        border: '--bs-border-color',
        marker: '--canvas-list-marker',
        link: '--canvas-preview-link',
        hover: '--canvas-preview-hover',
        focus: '--canvas-preview-focus',
        active: '--canvas-preview-active',
    };
    const resets = [];
    for (const mode of form.querySelectorAll('[data-palette-mode]')) {
        const preview = mode.querySelector('[data-palette-preview]');
        const surface = preview.querySelector('[data-palette-surface]') || preview;
        const icon = preview.querySelector('[data-palette-signal-icon]');
        const contrast = mode.querySelector('[data-palette-contrast]');
        const linkContrast = mode.querySelector('[data-link-contrast]');
        const linkStates = preview.querySelectorAll('[data-link-state]');
        const colors = new Map();
        const customColors = new Map();
        const headingContrast = mode.querySelector('[data-heading-contrast]');
        const updateHeadingPreview = () => {
            if (!headingContrast) return;
            const warnings = [];
            for (const sample of preview.querySelectorAll('[data-palette-heading]')) {
                const color = colors.get(sample.dataset.paletteHeading);
                if (!color) continue;
                sample.style.color = color;
                if (canvasColorContrast(color, headingContrast.dataset.background) < 4.5) warnings.push(sample.textContent.trim());
            }
            const message = warnings.length ? headingContrast.dataset.warning + ' ' + warnings.join(', ') : '';
            if (headingContrast.textContent !== message) headingContrast.textContent = message;
        };
        const inputContrast = mode.querySelector('[data-input-contrast]');
        const updateInputPreview = () => {
            if (!inputContrast || colors.size < 6) return;
            const text = colors.get('text');
            const background = colors.get('background');
            const placeholder = colors.get('placeholder');
            const focus = colors.get('focus_border');
            for (const sample of preview.querySelectorAll('[data-input-sample]')) {
                const state = sample.dataset.inputSample;
                const border = state === 'normal' || (state === 'hover' && !customColors.get('hover_border'))
                    ? 'border' : state + '_border';
                sample.style.color = text;
                sample.style.backgroundColor = background;
                sample.style.borderColor = colors.get(border);
                sample.style.setProperty('--canvas-input-preview-placeholder', placeholder);
                if (state === 'focus') sample.style.outline = '2px solid ' + focus;
            }
            const warnings = [];
            if (canvasColorContrast(text, background) < 4.5) warnings.push(inputContrast.dataset.textWarning);
            if (canvasColorContrast(placeholder, background) < 4.5) warnings.push(inputContrast.dataset.placeholderWarning);
            if (canvasColorContrast(focus, background) < 3) warnings.push(inputContrast.dataset.focusWarning);
            const message = warnings.join(' ');
            if (inputContrast.textContent !== message) inputContrast.textContent = message;
        };
        const panelContrast = mode.querySelector('[data-panel-contrast]');
        const updatePanelContrast = () => {
            if (!panelContrast) return;
            const frame = preview.dataset.panelPreview === 'frame';
            const foreground = colors.get(frame ? 'border' : 'text');
            const list = preview.dataset.panelPreview === 'list';
            const background = frame || list ? panelContrast.dataset.background : colors.get('background');
            if (!foreground || !background) return;
            const warnings = [];
            if (canvasColorContrast(foreground, background) < (frame ? 3 : 4.5)) warnings.push(panelContrast.dataset.warning);
            const marker = colors.get('marker');
            if (list && marker && canvasColorContrast(marker, background) < 4.5) warnings.push(panelContrast.dataset.markerWarning);
            const message = warnings.join(' ');
            if (panelContrast.textContent !== message) panelContrast.textContent = message;
        };
        const tableContrast = mode.querySelector('[data-table-contrast]');
        const updateTablePreview = () => {
            if (!tableContrast || colors.size < 8) return;
            const rowText = colors.get('row_text');
            const highlightText = customColors.get('highlight_text') || rowText;
            const table = preview.querySelector('[data-table-preview]');
            for (const [field, color] of colors) {
                table.style.setProperty('--canvas-table-' + field.replaceAll('_', '-'), field === 'highlight_text' ? highlightText : color);
            }
            mode.querySelector('[data-palette-field="highlight_text"] input[type="color"]').value = highlightText;
            const samples = [
                ['th', colors.get('header_text'), colors.get('header_background')],
                ['[data-table-state=row]', rowText, colors.get('row_background')],
                ['[data-table-state=stripe]', rowText, colors.get('stripe_background')],
                ['[data-table-state=highlight]', highlightText, colors.get('highlight_background')],
            ];
            const warnings = samples.filter(([, text, background]) => canvasColorContrast(text, background) < 4.5)
                .map(([selector]) => table.querySelector(selector).textContent.trim());
            const message = warnings.length ? tableContrast.dataset.warning + ' ' + warnings.join(', ') : '';
            if (tableContrast.textContent !== message) tableContrast.textContent = message;
        };
        const buttonContrast = mode.querySelector('[data-button-contrast]');
        const buttonSamples = preview.querySelectorAll('[data-button-state]');
        const updateButtonPreview = () => {
            if (!buttonContrast) return;
            const warnings = new Set();
            for (const sample of buttonSamples) {
                const state = sample.dataset.buttonState;
                const textKey = state + '_text';
                const backgroundKey = state + '_background';
                if (!colors.has(textKey) || !colors.has(backgroundKey)) continue;
                const outline = sample.dataset.buttonVariant === 'outline';
                const inheritedHover = state === 'focus' ? 'hover_' : null;
                const customText = customColors.get(textKey) || (inheritedHover && customColors.get(inheritedHover + 'text'));
                const customBackground = customColors.get(backgroundKey) || (inheritedHover && customColors.get(inheritedHover + 'background'));
                const text = customText || (outline ? sample.dataset.defaultText : colors.get(textKey));
                const background = customBackground || (outline ? sample.dataset.defaultBackground : colors.get(backgroundKey));
                sample.style.color = text;
                sample.style.backgroundColor = outline && state === 'normal' && !customBackground ? 'transparent' : background;
                if (canvasColorContrast(text, background) < 4.5) {
                    const variant = sample.closest('[role="group"]').getAttribute('aria-label');
                    warnings.add(variant + ' – ' + sample.textContent.trim());
                }
            }
            const message = warnings.size ? buttonContrast.dataset.warning + ' ' + [...warnings].join(', ') : '';
            if (buttonContrast.textContent !== message) buttonContrast.textContent = message;
        };
        const updateLinkContrast = () => {
            if (!linkContrast) return;
            const background = preview.dataset.linkPreview;
            const lowContrast = Array.from(linkStates).filter(state => {
                const color = colors.get(state.dataset.linkState);
                return color && canvasColorContrast(color, background) < 4.5;
            }).map(state => state.textContent);
            const message = lowContrast.length ? linkContrast.dataset.warning + ' ' + lowContrast.join(', ') : '';
            if (linkContrast.textContent !== message) linkContrast.textContent = message;
        };
        const updateContrast = () => {
            if (!contrast || !['background', 'text', 'icon'].every((name) => colors.has(name))) return;
            const background = colors.get('background');
            const text = colors.get('text');
            const iconColor = colors.get('icon') || text;
            icon.style.color = iconColor;
            mode.querySelector('[data-palette-field="icon"] input[type="color"]').value = iconColor;
            const warnings = [];
            if (canvasColorContrast(text, background) < 4.5) warnings.push(contrast.dataset.textWarning);
            if (canvasColorContrast(iconColor, background) < 3) warnings.push(contrast.dataset.iconWarning);
            const message = warnings.join(' ');
            if (contrast.textContent !== message) contrast.textContent = message;
        };
        for (const field of mode.querySelectorAll('[data-palette-field]')) {
            const text = field.querySelector('input[type="text"]');
            const picker = field.querySelector('input[type="color"]');
            const name = field.dataset.paletteField;
            const swatch = preview.querySelector(`[data-palette-swatch="${name}"]`);
            const sync = () => {
                const custom = /^#[a-f0-9]{6}$/i.test(text.value) ? text.value : '';
                const color = custom || field.dataset.paletteDefault;
                colors.set(name, name === 'icon' ? custom : color);
                if (buttonContrast || tableContrast || inputContrast) customColors.set(name, custom);
                picker.value = color;
                if (swatch) swatch.style.backgroundColor = color;
                else if (!tableContrast && !inputContrast && properties[name]) surface.style.setProperty(properties[name], color);
                updateContrast();
                updateLinkContrast();
                updateButtonPreview();
                updateTablePreview();
                updatePanelContrast();
                updateInputPreview();
                updateHeadingPreview();
            };
            const reset = () => {
                text.value = '';
                sync();
            };
            text.addEventListener('input', sync);
            picker.addEventListener('input', () => {
                text.value = picker.value;
                sync();
            });
            field.querySelector('[data-palette-reset]').addEventListener('click', reset);
            if (!text.disabled) resets.push(reset);
            sync();
        }
    }
    form.querySelector('[data-palette-reset-all]')?.addEventListener('click', () => {
        for (const reset of resets) reset();
    });
}

for (const library of document.querySelectorAll('[data-palette-library]')) {
    const body = library.querySelector('tbody');
    const filter = library.querySelector('[data-library-filter]');
    const locale = document.documentElement.lang || undefined;
    const collator = new Intl.Collator(locale, { numeric: true, sensitivity: 'base' });
    filter.addEventListener('input', () => {
        const query = filter.value.trim().toLocaleLowerCase(locale);
        for (const row of body.rows) {
            row.hidden = ![...row.cells].slice(0, 3).some(cell =>
                cell.textContent.toLocaleLowerCase(locale).includes(query));
        }
        library.querySelector('[data-library-empty]').hidden = [...body.rows].some(row => !row.hidden);
    });
    const sorters = library.querySelectorAll('[data-library-sort]');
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
            const index = Number(button.dataset.librarySort);
            const rows = [...body.rows];
            rows.sort((a, b) => (descending ? -1 : 1)
                * collator.compare(a.cells[index].textContent.trim(), b.cells[index].textContent.trim()));
            body.append(...rows);
        });
    }

    const create = library.querySelector('#canvas-library-new');
    const mode = create?.querySelector('[data-library-new-mode]');
    const current = JSON.parse(library.dataset.currentColors);
    const setColors = (colors) => {
        for (const picker of create.querySelectorAll('[data-library-field]')) {
            picker.value = colors[picker.dataset.libraryField];
        }
    };
    mode?.addEventListener('change', () => setColors(current[mode.value]));
    for (const button of library.querySelectorAll('[data-library-open]')) {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.libraryOpen);
            if (dialog === create) {
                create.querySelector('form').reset();
                setColors(current[mode.value]);
            }
            dialog.showModal();
        });
    }
    for (const button of library.querySelectorAll('[data-library-copy]')) {
        button.addEventListener('click', () => {
            mode.value = button.dataset.libraryCopy;
            create.querySelector('[data-library-name]').value = '';
            setColors(JSON.parse(button.dataset.libraryColors));
            create.showModal();
        });
    }
}

for (const form of document.querySelectorAll('[data-canvas-palette]')) {
    setupCanvasPalette(form);
    form.addEventListener('invalid', (event) => {
        let section = event.target.closest('details.canvas-settings-section');
        while (section) {
            section.open = true;
            section = section.parentElement.closest('details.canvas-settings-section');
        }
    }, true);
}
