document.querySelectorAll('[data-widget-form]').forEach((form) => {
    const name = form.elements.namedItem('canvas_widget[name]');
    const text = form.elements.namedItem('canvas_widget[text]');
    const type = form.elements.namedItem('canvas_widget[type]');
    const css = form.elements.namedItem('canvas_widget[css]');
    const cssField = form.querySelector('[data-widget-css-field]');
    const htmlHelp = form.querySelector('[data-widget-html-help]');
    const htmlError = form.querySelector('[data-widget-html-error]');
    const imageMetadata = ['alt', 'image_description', 'image_source'].map((key) => {
        const name = 'canvas_widget[' + key + ']';
        return {name, field: form.elements.namedItem(name)};
    });
    const imageError = form.querySelector('[data-widget-image-error]');
    const imageLabel = form.querySelector('[data-widget-image-label]');
    const imageHelp = form.querySelector('[data-widget-image-media-help]');
    const textLabel = form.querySelector('[data-widget-text-label]');
    const linksHelp = form.querySelector('[data-widget-links-help]');
    const linksError = form.querySelector('[data-widget-links-error]');
    const textField = form.querySelector('[data-widget-text-field]');
    const linkEditor = form.querySelector('[data-widget-link-editor]');
    const linkRows = linkEditor.querySelector('[data-widget-link-rows]');
    const linkTemplate = linkEditor.querySelector('[data-widget-link-template]');
    const addLink = linkEditor.querySelector('[data-widget-link-add]');
    const preview = form.querySelector('[data-widget-preview]');
    const area = preview.querySelector('[data-widget-preview-area]');
    const sample = preview.querySelector('[data-widget-preview-sample]');
    const theme = preview.querySelector('[data-widget-preview-theme]');
    const layout = preview.querySelector('[data-widget-preview-layout]');
    const device = preview.querySelector('[data-widget-preview-device]');
    const conditions = Array.from(preview.querySelectorAll('[data-widget-preview-condition]'));
    const visibilityNote = preview.querySelector('[data-widget-preview-visibility-note]');
    const slots = new Map(Array.from(preview.querySelectorAll('[data-widget-preview-slot]'), (slot) => [
        slot.dataset.widgetPreviewSlot, slot
    ]));
    const previewName = preview.querySelector('[data-widget-preview-name]');
    const previewIcon = preview.querySelector('[data-widget-preview-icon]');
    const placementDevices = JSON.parse(form.dataset.widgetPlacementDevices || '{}');
    const previewText = preview.querySelector('[data-widget-preview-text]');

    const pagePreview = form.querySelector('[data-widget-page-preview]');
    const pageFrame = pagePreview?.querySelector('iframe');
    const pageStatus = pagePreview?.querySelector('[data-widget-page-preview-status]');
    const widgetId = form.elements.namedItem('canvas_widget[id]')?.value;
    let previewRequest;
    let previewTimer;
    const needsServerPreview = () => type.value === 'html' || type.value === 'image'
        || (type.value === 'links' && linkRows.querySelector('[data-widget-link-page]:enabled') !== null);
    const footerIconSource = form.dataset.widgetFooterIconSrc ?? '';

    function setStatus(node, message) {
        if (node.textContent !== message) node.textContent = message;
    }

    function updatePagePreview() {
        if (!pageFrame?.hasAttribute('src') || !pagePreview.open) return;
        const page = pageFrame.contentDocument;
        const targets = Array.from(page?.querySelectorAll('[data-canvas-widget-id]') ?? [])
            .filter((element) => element.dataset.canvasWidgetId === widgetId);
        for (const target of targets) {
            const sidebarLabel = target.querySelector('[data-widget-sidebar-label]');
            const heading = sidebarLabel?.parentElement ?? target.querySelector('h3');
            if (!heading.hasAttribute('data-widget-sidebar-title')) {
                (sidebarLabel ?? heading).textContent = previewName.textContent;
            }
            if (heading.hasAttribute('data-widget-footer-title')) {
                if (footerIconSource) {
                    const icon = page.importNode(previewIcon, true);
                    icon.hidden = false;
                    icon.src = footerIconSource;
                    heading.prepend(icon);
                }
            }
            target.querySelector('[data-canvas-widget-content]')?.replaceChildren(
                ...Array.from(previewText.childNodes, (node) => page.importNode(node, true))
            );
        }
        setStatus(pageStatus, targets.length ? '' : pageStatus.dataset.widgetPagePreviewStatus);
    }

    pagePreview?.addEventListener('toggle', () => {
        if (!pagePreview.open) return;
        if (!pageFrame.hasAttribute('src')) pageFrame.src = pageFrame.dataset.widgetPagePreviewUrl;
        else updatePagePreview();
        if (needsServerPreview()) updatePreview();
    });
    pageFrame?.addEventListener('load', updatePagePreview);

    function syncLinks() {
        const rows = Array.from(linkRows.children);
        const lines = rows.map((row, index) => {
            const number = String(index + 1);
            row.querySelector('[data-widget-link-number]').textContent = linkEditor.dataset.linkLabel.replace('%d', number);
            const remove = row.querySelector('[data-widget-link-remove]');
            remove.disabled = rows.length === 1;
            remove.setAttribute('aria-label', linkEditor.dataset.removeLabel.replace('%d', number));
            const label = row.querySelector('[data-widget-link-label]');
            const url = row.querySelector('[data-widget-link-url]');
            const page = row.querySelector('[data-widget-link-page]');
            const wiki = row.querySelector('[data-widget-link-kind]').value === 'wiki';
            url.disabled = row.querySelector('[data-widget-link-url-field]').hidden = wiki;
            page.disabled = row.querySelector('[data-widget-link-page-field]').hidden = !wiki;
            label.setCustomValidity(label.value.includes('|') ? linkEditor.dataset.separatorError : '');
            url.setCustomValidity('');
            const id = page.value.trim();
            const validId = !id || (/^:?[\p{L}\p{M}\p{N}_.-]+(?::[\p{L}\p{M}\p{N}_.-]+)*$/u.test(id)
                && !id.split(':').some((part) => part === '.' || part === '..'));
            page.setCustomValidity(validId ? '' : linkEditor.dataset.pageError);
            const target = wiki ? 'wiki:' + id : url.value.trim();
            return label.value || (wiki ? id : url.value) ? label.value.trim() + ' | ' + target : '';
        });
        text.value = lines.join('\n');
        const lastTarget = rows.at(-1)?.querySelector(':is([data-widget-link-url], [data-widget-link-page]):enabled');
        if (lastTarget && Array.from(text.value).length > text.maxLength) {
            lastTarget.setCustomValidity(linkEditor.dataset.lengthError);
        }
        updatePreview();
    }

    function appendLink(labelValue = '', targetValue = '') {
        const row = linkTemplate.content.firstElementChild.cloneNode(true);
        const label = row.querySelector('[data-widget-link-label]');
        const url = row.querySelector('[data-widget-link-url]');
        label.value = labelValue;
        if (targetValue.startsWith('wiki:')) {
            row.querySelector('[data-widget-link-kind]').value = 'wiki';
            row.querySelector('[data-widget-link-page]').value = targetValue.slice(5);
        } else {
            url.value = targetValue;
        }
        row.querySelector('[data-widget-link-remove]').addEventListener('click', () => {
            const neighbor = row.nextElementSibling ?? row.previousElementSibling;
            row.remove();
            syncLinks();
            neighbor?.querySelector('[data-widget-link-label]').focus();
        });
        linkRows.append(row);
        return label;
    }

    function updateEditor() {
        const isLinks = type.value === 'links';
        const isImage = type.value === 'image';
        const isPageInfo = type.value === 'page_info';
        cssField.hidden = htmlHelp.hidden = type.value !== 'html';
        css.disabled = type.value !== 'html';
        imageLabel.hidden = imageHelp.hidden = !isImage;
        for (const {field} of imageMetadata) {
            field.disabled = field.closest('[data-widget-image-field]').hidden = !isImage;
        }
        textLabel.hidden = isImage;
        text.setAttribute('aria-labelledby', isImage ? imageLabel.id : textLabel.id);
        const description = {image: imageHelp.id, html: htmlHelp.id, links: linksHelp.id}[type.value];
        if (description) text.setAttribute('aria-describedby', description);
        else text.removeAttribute('aria-describedby');
        text.rows = isImage ? 1 : 4;
        form.querySelector('[data-widget-page-info-help]').hidden = !isPageInfo;
        textField.hidden = isLinks || isPageInfo;
        text.disabled = isPageInfo;
        text.required = !isLinks && !isPageInfo;
        linkEditor.hidden = !isLinks;
        linkRows.replaceChildren();
        if (isLinks) {
            const values = text.value.split(/\r\n|[\n\v\f\r\u0085\u2028\u2029]/u).filter((line) => line.trim());
            for (const line of values) {
                const separator = line.indexOf('|');
                if (separator < 0) appendLink(line.trim());
                else appendLink(line.slice(0, separator).trim(), line.slice(separator + 1).trim());
            }
            if (!values.length) appendLink();
            syncLinks();
        } else {
            updatePreview();
        }
    }

    linkRows.addEventListener('input', syncLinks);
    linkRows.addEventListener('change', (event) => {
        if (event.target.matches('[data-widget-link-kind]')) syncLinks();
    });
    addLink.addEventListener('click', () => {
        const label = appendLink();
        syncLinks();
        label.focus();
    });

    function updatePreview() {
        clearTimeout(previewTimer);
        previewRequest?.abort();
        previewName.textContent = name.value.trim();
        previewText.replaceChildren();
        setStatus(htmlError, '');
        setStatus(imageError, '');
        setStatus(linksError, '');
        if (needsServerPreview()) {
            if (text.value.trim() && (preview.open || pagePreview?.open)) {
                previewTimer = setTimeout(loadServerPreview, 250);
            }
        } else if (type.value === 'page_info') {
            previewText.textContent = form.querySelector('[data-widget-page-info-help]').textContent;
        } else if (type.value === 'links') {
            const list = document.createElement('ul');
            list.className = 'mb-0 ps-3';
            for (const line of text.value.split('\n')) {
                const separator = line.indexOf('|');
                if (separator < 0) continue;
                const label = line.slice(0, separator).trim();
                const target = line.slice(separator + 1).trim();
                if (!label || !/^https?:\/\/[^\s\\]+$/i.test(target)) continue;
                const item = document.createElement('li');
                const link = document.createElement('span');
                link.className = 'text-decoration-underline';
                link.textContent = label;
                item.append(link);
                list.append(item);
            }
            previewText.append(list);
        } else {
            const paragraph = document.createElement('p');
            paragraph.className = 'mb-0 text-break';
            text.value.trim().split('\n').forEach((line, index) => {
                if (index > 0) paragraph.append(document.createElement('br'));
                paragraph.append(line);
            });
            previewText.append(paragraph);
        }
        updatePagePreview();
    }

    async function loadServerPreview() {
        const request = new AbortController();
        previewRequest = request;
        const [errorMessage, message] = {
            image: [imageError, imageError.dataset.widgetImageError],
            html: [htmlError, htmlError.dataset.widgetHtmlError],
            links: [linksError, linksError.dataset.widgetLinksError],
        }[type.value];
        const body = new URLSearchParams({
            sectok: form.elements.namedItem('sectok').value,
            canvas_save_general: '1',
            canvas_preview_widget_content: '1',
            'canvas_widget[type]': type.value,
            'canvas_widget[text]': text.value,
            'canvas_widget[css]': css.value,
        });
        if (type.value === 'image') {
            for (const {name, field} of imageMetadata) body.set(name, field.value);
        }
        try {
            const response = await fetch(form.action, {method: 'POST', body, signal: request.signal});
            if (!response.ok) throw new Error('Widget preview rejected');
            const {markup} = await response.json();
            if (request.signal.aborted) return;
            const checked = document.createElement('template');
            checked.innerHTML = markup;
            previewText.replaceChildren(checked.content);
            updatePagePreview();
        } catch {
            if (!request.signal.aborted) setStatus(errorMessage, message);
        }
    }

    function placeSample() {
        slots.get(area.value).append(sample);
        updateFooterIcon();
    }

    function updateFooterIcon() {
        const source = footerIconSource;
        previewIcon.hidden = area.value !== 'footer' || !source;
        if (source) previewIcon.src = source;
        else previewIcon.removeAttribute('src');
        updatePagePreview();
    }

    function updateTheme() {
        layout.dataset.bsTheme = theme.value;
    }

    function updateWidth() {
        layout.style.width = device.value + 'px';
    }

    area.addEventListener('change', placeSample);
    device.addEventListener('change', updateWidth);
    updateWidth();
    theme.addEventListener('change', updateTheme);
    updateTheme();
    placeSample();
    function updateVisibility() {
        const target = area.value;
        const filters = conditions.filter((condition) => {
            const field = form.elements.namedItem('canvas_widget[' + condition.dataset.widgetPreviewCondition + ']');
            return field && field.value.trim() !== '';
        });
        const read = conditions.find((condition) => condition.dataset.widgetPreviewCondition === 'read');
        for (const condition of conditions) {
            condition.disabled = condition === read ? target !== 'content' && filters.length === 0 : !filters.includes(condition);
        }
        const hiddenOnDevice = placementDevices[target]?.includes(device.selectedOptions[0].dataset.widgetDevice) === false;
        sample.hidden = hiddenOnDevice || conditions.some((condition) => !condition.disabled && !condition.checked);
        setStatus(visibilityNote, sample.hidden ? visibilityNote.dataset.widgetPreviewVisibilityNote : '');
    }

    area.addEventListener('change', updateVisibility);
    device.addEventListener('change', updateVisibility);
    for (const condition of conditions) {
        condition.addEventListener('change', updateVisibility);
        const field = form.elements.namedItem('canvas_widget[' + condition.dataset.widgetPreviewCondition + ']');
        if (field) field.addEventListener('input', updateVisibility);
    }
    updateVisibility();
    name.addEventListener('input', updatePreview);
    text.addEventListener('input', updatePreview);
    css.addEventListener('input', updatePreview);
    for (const {field} of imageMetadata) field.addEventListener('input', updatePreview);
    preview.addEventListener('toggle', () => {
        if (needsServerPreview()) updatePreview();
    });
    type.addEventListener('change', updateEditor);
    updateEditor();
    preview.hidden = false;
    if (pagePreview) pagePreview.hidden = false;
});
