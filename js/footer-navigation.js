function canvasFooterDisclosures(container) {
    const groups = Array.from(container.querySelectorAll('[data-canvas-navigation-menu]'), (menu) => {
        const heading = menu.querySelector('h3');
        const links = menu.querySelector('ul');
        const details = document.createElement('details');
        const summary = document.createElement('summary');
        summary.className = 'fw-semibold';
        summary.textContent = menu.getAttribute('aria-label');
        details.append(summary);
        return { menu, heading, links, details, summary };
    });

    return (collapsed, showHeadings = true) => {
        for (const { menu, heading, links, details, summary } of groups) {
            if (heading) heading.hidden = collapsed || !showHeadings;
            if (collapsed === details.isConnected) continue;

            const focused = document.activeElement;
            const linkFocused = links.contains(focused);
            if (collapsed) {
                menu.append(details);
                details.append(links);
                if (linkFocused) {
                    details.open = true;
                    focused.focus();
                }
            } else {
                const summaryFocused = summary === focused;
                menu.insertBefore(links, details);
                details.remove();
                if (linkFocused) focused.focus();
                else if (summaryFocused) links.querySelector('a[href]')?.focus();
            }
        }
    };
}

const footerDisclosures = document.querySelector('[data-canvas-footer-disclosures]');
if (footerDisclosures) {
    const tabletBreakpoint = Number(document.documentElement.dataset.canvasTabletBreakpoint);
    const phone = window.matchMedia(`(width < ${tabletBreakpoint}px)`);
    const updateDisclosures = canvasFooterDisclosures(footerDisclosures);
    const update = () => updateDisclosures(phone.matches);
    update();
    phone.addEventListener('change', update);
}

function canvasUpdateFooterNotices(notices, layout, order, align) {
    notices.dataset.noticeLayout = layout;
    notices.dataset.noticeAlign = align;
    const first = notices.querySelector(`[data-footer-notice-item="${order.split('-')[0]}"]`);
    if (first && first !== notices.firstElementChild) {
        const focused = document.activeElement;
        notices.prepend(first);
        if (first.contains(focused)) focused.focus({ preventScroll: true });
    }
}

function canvasUpdateFooterAreas(areas, baseRows, baseOrder, settings, isEnabled) {
    areas.dataset.footerRows = settings.rows === 'inherit' ? baseRows : settings.rows;
    areas.dataset.footerAlign = settings.align;
    const order = settings.order === 'inherit' ? baseOrder : settings.order;
    const focused = document.activeElement;
    const focusArea = focused?.closest('[data-footer-area]');
    let next = areas.firstElementChild;
    for (const name of order.split('-')) {
        const area = areas.querySelector(`[data-footer-area="${name}"]`);
        if (!area) continue;
        area.hidden = settings[name] !== '1' || !isEnabled(name);
        if (area !== next) areas.insertBefore(area, next);
        next = area.nextElementSibling;
    }
    if (focusArea && areas.contains(focusArea) && !focusArea.hidden && focused !== document.activeElement) {
        focused.focus({ preventScroll: true });
    }
}

const footerNotices = document.querySelector('[data-footer-notices]');
const footerAreas = document.querySelector('[data-footer-areas]');
if (footerNotices || footerAreas) {
    const tablet = window.matchMedia(`(min-width: ${document.documentElement.dataset.canvasTabletBreakpoint}px)`);
    const desktop = window.matchMedia(`(min-width: ${document.documentElement.dataset.canvasDesktopBreakpoint}px)`);
    const update = () => {
        const device = desktop.matches ? 'desktop' : tablet.matches ? 'tablet' : 'mobile';
        if (footerNotices) {
            canvasUpdateFooterNotices(footerNotices, ...['layout', 'order', 'align'].map(
                (option) => footerNotices.getAttribute(`data-notice-${option}-${device}`)
            ));
        }
        if (footerAreas) {
            const settings = JSON.parse(footerAreas.getAttribute(`data-footer-${device}`));
            canvasUpdateFooterAreas(footerAreas, footerAreas.dataset.footerBaseRows, footerAreas.dataset.footerBaseOrder, settings, () => true);
        }
    };
    tablet.addEventListener('change', update);
    desktop.addEventListener('change', update);
    update();
}

const footerForm = document.querySelector('[data-footer-display-form]');
if (footerForm?.querySelector('[data-footer-preview]')) {
    footerForm.addEventListener('invalid', (event) => {
        const section = event.target.closest('details.canvas-settings-section');
        if (section) section.open = true;
    }, true);
    const preview = footerForm.querySelector('[data-footer-preview]');
    const device = preview.querySelector('[data-footer-preview-device]');
    const context = preview.querySelector('[data-footer-preview-context]');
    const groups = preview.querySelector('[data-footer-preview-groups]');
    const empty = preview.querySelector('[data-footer-preview-empty]');
    const reset = footerForm.querySelector('[data-footer-display-reset]');
    const pageInfo = preview.querySelector('[data-footer-info-preview]');
    const tagline = preview.querySelector('[data-footer-preview-tagline]');
    const copyright = preview.querySelector('[data-footer-preview-copyright]');
    const widgetList = footerForm.querySelector('[data-footer-widget-list]');
    const widgetOrder = footerForm.querySelector('[data-footer-widget-order]');
    const widgetPreview = preview.querySelector('[data-footer-widget-preview]');
    const widgetPreviewEmpty = preview.querySelector('[data-footer-widget-preview-empty]');
    const renderWidgets = () => {
        if (!widgetList) return;
        const sections = new Map(Array.from(widgetPreview.children, (node) => [node.dataset.canvasWidgetId, node]));
        for (const item of widgetList.children) {
            item.querySelector('[data-footer-widget-move="up"]')?.toggleAttribute('disabled', !item.previousElementSibling);
            item.querySelector('[data-footer-widget-move="down"]')?.toggleAttribute('disabled', !item.nextElementSibling);
            const section = sections.get(item.dataset.menuEntry);
            if (section) widgetPreview.append(section);
        }
    };
    if (widgetList && !widgetOrder.disabled) {
        const saveDraftOrder = () => {
            widgetOrder.value = JSON.stringify(Array.from(widgetList.children, (item) => item.dataset.menuEntry));
            renderWidgets();
        };
        widgetList.addEventListener('canvas-widget-order', saveDraftOrder);
        widgetList.addEventListener('click', (event) => {
            const button = event.target.closest('[data-footer-widget-move]');
            if (!button) return;
            const item = button.closest('[data-menu-entry]');
            if (button.dataset.footerWidgetMove === 'up') item.previousElementSibling?.before(item);
            else item.nextElementSibling?.after(item);
            saveDraftOrder();
            if (button.disabled) item.querySelector('[data-footer-widget-move]:enabled')?.focus();
            else button.focus();
        });
        renderWidgets();
    }
    const noticeValues = JSON.parse(preview.dataset.footerNoticeValues || '{}');
    const showLinkStyle = (item, key) => {
        const linked = /^https?:\/\//i.test((noticeValues[key] ?? '').trim());
        item.classList.toggle('text-decoration-underline', linked);
        item.classList.toggle('link-primary', linked);
    };
    const field = (name) => footerForm.elements.namedItem(`canvas_footer_display[footer_navigation_${name}]`);
    let previewDevice;
    let updateDisclosures;

    const updatePreview = () => {
        const value = (key) => footerForm.elements.namedItem(`canvas_footer_display[${key}]`)?.value ?? noticeValues[key] ?? '';
        const matchesRule = context.value !== '' && value(`footer_hide_${context.value}`)
            .split(',').some((entry) => entry.trim() !== '');
        const enabled = value('footer_enabled') === '1'
            && value(`footer_visible_${device.value}`) === '1'
            && !device.selectedOptions[0].hasAttribute('data-footer-preview-layout-hidden')
            && !matchesRule;
        const sticky = value('footer_mode') === 'sticky';
        if (tagline) {
            tagline.hidden = value('footer_tagline_enabled') !== '1';
            showLinkStyle(tagline, 'footer_tagline_url');
        }
        const text = value('footer_copyright_text').trim();
        const year = copyright.dataset.currentYear;
        const start = value('footer_copyright_start_year').trim();
        const mode = value('footer_copyright_year_mode');
        let yearLabel = '';
        if (mode === 'current') yearLabel = year;
        if (mode === 'range' && /^[1-9][0-9]{0,3}$/.test(start) && Number(start) <= Number(year)) {
            yearLabel = start === year ? year : `${start}–${year}`;
        }
        copyright.hidden = value('footer_copyright_enabled') !== '1' || text === '';
        copyright.textContent = text && yearLabel ? `${text} ${yearLabel}` : text;
        showLinkStyle(copyright, 'footer_copyright_url');
        const notices = preview.querySelector('[data-footer-preview-notices]');
        notices.hidden = copyright.hidden && (!tagline || tagline.hidden);
        canvasUpdateFooterNotices(notices, ...['layout', 'order', 'align'].map(
            (option) => value(`footer_notice_${option}_${device.value}`)
        ));
        if (pageInfo) {
            pageInfo.dataset.infoSeparator = value('footer_info_separator');
            for (const [option, attribute] of [['layout', 'infoLayout'], ['align', 'infoAlign'], ['mode', 'infoMode']]) {
                pageInfo.dataset[attribute] = value(`footer_info_${option}_${device.value}`);
            }
            for (const name of value('footer_info_order').split('-')) {
                const entry = pageInfo.querySelector(`[data-footer-page-info="${name}"]`);
                if (entry) pageInfo.append(entry);
            }
        }
        widgetPreview.dataset.widgetLayout = value('footer_widget_layout');
        for (const widget of widgetPreview.children) {
            widget.hidden = widget.dataset.widgetFooterHiddenDevices.split(' ').includes(device.value);
        }
        widgetPreviewEmpty.hidden = [...widgetPreview.children].some((widget) => !widget.hidden);
        const areas = preview.querySelector('[data-footer-preview-areas]');
        const areaSettings = Object.fromEntries(['rows', 'order', 'align', 'info', 'navigation', 'widgets'].map(
            (option) => [option, value(`footer_area_${option}_${device.value}`)]
        ));
        canvasUpdateFooterAreas(areas, value('footer_rows'), value('footer_area_order'), areaSettings,
            (name) => value(`footer_area_${name}`) === '1');
        preview.querySelector('[data-footer-preview-area]').hidden = !enabled;
        preview.querySelector('[data-footer-preview-content]').classList.toggle('flex-grow-1', enabled && sticky);

        if (previewDevice !== device.value) {
            previewDevice = device.value;
            const template = preview.querySelector(`[data-footer-preview-template="${previewDevice}"]`);
            groups.replaceChildren(template.content.cloneNode(true));
            for (const link of groups.querySelectorAll('a')) link.removeAttribute('href');
            updateDisclosures = canvasFooterDisclosures(groups);
        }

        const layout = field(`layout_${previewDevice}`).selectedOptions[0].dataset;
        groups.style.setProperty('--canvas-footer-nav-display', layout.display);
        groups.style.setProperty('--canvas-footer-nav-columns', layout.columns);
        groups.style.setProperty('--canvas-footer-nav-align', field(`align_${previewDevice}`).value);

        const showIcons = (noticeValues.footer_navigation_icons ?? '1') === '1';
        for (const icon of groups.querySelectorAll('img')) icon.hidden = !showIcons;
        updateDisclosures(previewDevice === 'mobile' && noticeValues.footer_navigation_collapsible_mobile === '1',
            (noticeValues.footer_navigation_headings ?? '1') === '1');
        empty.hidden = groups.childElementCount > 0;
    };

    footerForm.addEventListener('change', updatePreview);
    footerForm.addEventListener('input', updatePreview);
    reset?.addEventListener('click', () => {
        for (const input of footerForm.querySelectorAll('[data-footer-default]:enabled')) {
            if (input.type === 'checkbox') input.checked = input.dataset.footerDefault === '1';
            else input.value = input.dataset.footerDefault;
        }
        if (widgetList && !widgetOrder.disabled) {
            const items = new Map(Array.from(widgetList.children, (item) => [item.dataset.menuEntry, item]));
            for (const id of JSON.parse(widgetOrder.dataset.libraryOrder)) widgetList.append(items.get(id));
            renderWidgets();
        }
        updatePreview();
    });

    updatePreview();
    preview.hidden = false;
    if (reset) reset.hidden = false;
}
