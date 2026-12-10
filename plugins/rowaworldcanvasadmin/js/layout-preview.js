(() => {
    const preview = document.getElementById('canvas-layout-preview');
    const width = document.getElementById('canvas-layout-width');
    const areas = document.getElementById('canvas-page-areas');
    areas.addEventListener('invalid', (event) => {
        if (event.target.form !== width.form) return;
        for (let section = event.target.closest('details.canvas-settings-section');
            section; section = section.parentElement.closest('details.canvas-settings-section')) {
            section.open = true;
        }
    }, true);
    const layoutMax = document.getElementById('canvas-layout-max');
    const fullWidth = document.getElementById('canvas-layout-full-width');
    const device = document.getElementById('canvas-preview-device');
    const tabletBreakpoint = document.querySelector('[data-preview-breakpoint="tablet"]');
    const desktopBreakpoint = document.querySelector('[data-preview-breakpoint="desktop"]');
    const savedBreakpoints = [tabletBreakpoint.valueAsNumber, desktopBreakpoint.valueAsNumber];
    const bar = preview.querySelector('[data-content-width]');
    const header = preview.querySelector('[data-preview-header]');
    const info = preview.querySelector('[data-preview-info]');
    const sidebar = preview.querySelector('[data-preview-sidebar]');
    const footer = preview.querySelector('[data-preview-footer]');
    const layout = preview.querySelector('[data-layout-width]');
    const layoutOutput = preview.querySelector('[data-preview-layout-width]');
    const output = preview.querySelector('[data-preview-width]');
    const alignments = new Map(Array.from(document.querySelectorAll('[data-preview-alignment]'),
        (field) => [field.dataset.previewAlignment, field]));
    const positions = {left: 'flex-start', center: 'center', right: 'flex-end'};
    const variants = new Map(Array.from(document.querySelectorAll('[data-preview-variant]'),
        (field) => [field.dataset.previewVariant, field]));
    const spacing = new Map(Array.from(document.querySelectorAll('[data-preview-spacing]'),
        (field) => [field.dataset.previewSpacing, field]));
    const spacingSteps = ['0', '0.25', '0.5', '1', '1.5', '3'];
    const spacingValue = (field, fallback) =>
        `${spacingSteps[spacing.get(field + '-' + device.value)?.value] ?? fallback}rem`;
    const deviceWidths = new Map(Array.from(document.querySelectorAll('[data-preview-width-mode]'), (mode) => {
        const group = mode.nextElementSibling;
        return [mode.dataset.previewWidthMode, {mode, group, limit: group.querySelector('input')}];
    }));
    const applyMode = ({mode, group, limit}) => {
        group.hidden = mode.value !== 'custom';
        limit.disabled = mode.disabled || group.hidden;
        limit.required = !limit.disabled;
    };
    const resolveWidth = ({mode, limit}, fallback, full, available) => {
        if (mode.value === 'full' || (mode.value === 'inherit' && full)) return available;
        const input = mode.value === 'custom' ? limit : fallback;
        const pixels = input.valueAsNumber;
        return Number.isInteger(pixels) && pixels >= 320 && pixels <= Number(input.max)
            ? Math.min(pixels, available) : 0;
    };

    const update = () => {
        const valid = [tabletBreakpoint, desktopBreakpoint].every(field => Number.isInteger(field.valueAsNumber)
            && field.valueAsNumber >= Number(field.min) && field.valueAsNumber <= Number(field.max))
            && tabletBreakpoint.valueAsNumber < desktopBreakpoint.valueAsNumber;
        const [tabletStart, desktopStart] = valid
            ? [tabletBreakpoint.valueAsNumber, desktopBreakpoint.valueAsNumber] : savedBreakpoints;
        const examples = [Math.min(390, tabletStart - 1), Math.min(Math.max(820, tabletStart), desktopStart - 1), Math.max(1440, desktopStart)];
        Array.from(device.options).forEach((option, index) => {
            option.textContent = `${option.dataset.deviceLabel} · ${examples[index]} px`;
        });
        const viewport = examples[device.selectedIndex];
        const selectedDevice = device.selectedOptions[0].dataset;
        const areaVisible = (area) => areas.querySelector(
            `input[type="checkbox"][name="canvas_area_visibility[${area}][]"][value="${selectedDevice.device}"]`
        ).checked;
        const alignment = alignments.get(device.value);
        const variant = variants.get(device.value).value;
        const sidebarRight = variant === 'right'
            || (variant === 'standard' && layout.dataset.previewSidebarPosition === 'right');
        sidebar.style.order = sidebarRight ? '1' : '-1';
        header.hidden = !areaVisible('header');
        info.hidden = !areaVisible('info');
        sidebar.hidden = selectedDevice.sidebarAvailable !== '1' || !areaVisible('sidebar');
        footer.hidden = selectedDevice.footerAvailable !== '1';
        const overall = resolveWidth(deviceWidths.get('layout-' + device.value), layoutMax, layoutMax.valueAsNumber === 0, viewport);
        const rootFontSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
        const margin = parseFloat(spacingValue('content-margin_x', '0')) * rootFontSize;
        const available = Math.max(0, overall - 2 * margin);
        const content = resolveWidth(deviceWidths.get('content-' + device.value), width, fullWidth.value === '1', available);
        layout.style.width = `${100 * overall / viewport}%`;
        for (const [area, element, paddingBlock] of [['header', header, '1'], ['info', info, '0.5'], ['footer', footer, '1']]) {
            const areaMargin = parseFloat(spacingValue(area + '-margin_x', '0')) * rootFontSize;
            element.style.width = `${100 * Math.max(0, overall - 2 * areaMargin) / viewport}%`;
            element.style.marginBlock = spacingValue(area + '-margin_y', '0');
            element.style.paddingInline = spacingValue(area + '-padding_x', '0.75');
            element.style.paddingBlock = spacingValue(area + '-padding_y', paddingBlock);
        }
        layout.style.justifyContent = positions[alignment.value];
        layout.style.paddingInline = overall ? `${100 * margin / viewport}%` : '0%';
        bar.style.width = available ? `${100 * content / available}%` : '0%';
        bar.style.paddingInline = spacingValue('content-padding_x', '0.75');
        bar.style.paddingBlock = spacingValue('content-padding_y', '1.5');
        bar.style.marginBlock = spacingValue('content-margin_y', '0');
        sidebar.style.paddingInline = spacingValue('sidebar-padding_x', '0.5');
        sidebar.style.paddingBlock = spacingValue('sidebar-padding_y', '0.5');
        const sidebarMargin = spacingValue('sidebar-margin_x', '0');
        sidebar.style.width = 'min(12rem, 18%)';
        sidebar.style.marginInline = sidebarMargin;
        sidebar.style.marginBlock = spacingValue('sidebar-margin_y', '0');
        layoutOutput.textContent = overall ? `${overall} / ${viewport} px` : '—';
        output.textContent = content ? `${content} px · ${alignment.selectedOptions[0].textContent}` : '—';
    };

    width.addEventListener('input', update);
    layoutMax.addEventListener('input', update);
    fullWidth.addEventListener('change', update);
    device.addEventListener('change', update);
    areas.addEventListener('change', (event) => {
        if (event.target.name.startsWith('canvas_area_visibility[')) update();
    });
    for (const field of [tabletBreakpoint, desktopBreakpoint]) field.addEventListener('input', update);
    for (const field of alignments.values()) field.addEventListener('change', update);
    for (const field of variants.values()) field.addEventListener('change', update);
    for (const field of spacing.values()) field.addEventListener('change', update);
    for (const fields of deviceWidths.values()) {
        fields.mode.addEventListener('change', () => {
            applyMode(fields);
            update();
        });
        fields.limit.addEventListener('input', update);
        applyMode(fields);
    }
    document.getElementById('canvas-layout-defaults')?.addEventListener('click', () => {
        for (const field of [width, layoutMax, fullWidth, tabletBreakpoint, desktopBreakpoint, ...alignments.values(), ...spacing.values(), ...variants.values()]) {
            if (!field.disabled) field.value = field.dataset.defaultValue;
        }
        for (const fields of deviceWidths.values()) {
            if (fields.mode.disabled) continue;
            fields.mode.value = fields.mode.dataset.defaultValue;
            fields.limit.value = fields.limit.dataset.defaultValue;
            applyMode(fields);
        }
        update();
    });
    update();
    preview.hidden = false;
})();
