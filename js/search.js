document.querySelectorAll('.canvas-search').forEach((search) => {
    const field = search.querySelector('#qsearch__in, [data-canvas-search-field]');
    const results = search.querySelector('#canvas-search-results, [data-canvas-search-results]');
    if (!field || !results) return;
    const status = search.querySelector('[data-canvas-search-status]');
    let timer;
    let pending;

    const close = () => {
        clearTimeout(timer);
        pending?.abort();
        results.hidden = true;
        results.replaceChildren();
        if (status) status.textContent = '';
    };

    const highlight = (link, label, pattern) => {
        let offset = 0;
        for (const match of label.matchAll(pattern)) {
            const mark = document.createElement('mark');
            mark.textContent = match[0];
            link.append(label.slice(offset, match.index), mark);
            offset = match.index + match[0].length;
        }
        link.append(label.slice(offset));
    };

    const suggest = async (term) => {
        const request = new AbortController();
        pending = request;

        try {
            const response = await fetch(results.dataset.endpoint, {
                method: 'POST',
                body: new URLSearchParams({ call: 'qsearch', q: encodeURIComponent(term) }),
                signal: request.signal,
            });
            if (!response.ok) return;

            const html = await response.text();
            if (request.signal.aborted) return;

            const doc = new DOMParser().parseFromString(html, 'text/html');
            const links = Array.from(doc.querySelectorAll('ul li a[href]')).slice(0, Number(results.dataset.max));
            if (!links.length) return;

            const list = document.createElement('ul');
            list.className = 'list-unstyled mb-0';
            const literal = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const pattern = new RegExp(literal, 'giu');
            for (const candidate of links) {
                const url = new URL(candidate.getAttribute('href'), window.location.href);
                if (url.origin !== window.location.origin) continue;

                const item = document.createElement('li');
                const link = document.createElement('a');
                link.href = url.href;
                highlight(link, candidate.textContent, pattern);
                item.append(link);
                list.append(item);
            }
            if (!list.childElementCount) return;
            results.replaceChildren(list);
            results.hidden = false;
            if (status) status.textContent = status.dataset.availableMessage;
        } catch {
            // The native full-text search form remains usable.
        }
    };

    const update = () => {
        close();
        const term = field.value.trim();
        if (!results.hasAttribute('data-suggestions-disabled') && Array.from(term).length >= Number(results.dataset.min)) {
            timer = setTimeout(() => suggest(term), 500);
        }
    };
    field.addEventListener('input', update);
    search.addEventListener('canvas-search-options', update);

    search.addEventListener('focusout', (event) => {
        if (!search.contains(event.relatedTarget)) close();
    });
    search.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !results.hidden) {
            event.stopPropagation();
            field.focus();
            close();
        }
    });
});
