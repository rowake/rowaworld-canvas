(() => {
    const tree = document.querySelector('#canvas-sitemap-tree[data-remember-branches]');
    if (!tree) return;

    const key = 'rowaworld_canvas.sitemap.branches.' + new URL('.', document.baseURI).pathname;
    let saved = new Set();
    try {
        const stored = JSON.parse(window.localStorage.getItem(key));
        if (Array.isArray(stored)) saved = new Set(stored.filter((id) => typeof id === 'string'));
    } catch {
        // The sitemap can still be expanded during this visit.
    }

    const branches = new Map();
    for (const link of tree.querySelectorAll('a[data-branch]')) {
        const item = link.closest('li');
        if (!item.querySelector(':scope > ul')) continue;
        branches.set(link.dataset.branch, { item, link });
    }

    const setExpanded = ({ item, link }, expanded) => {
        item.classList.toggle('open', expanded);
        item.classList.toggle('closed', !expanded);
        link.setAttribute('aria-expanded', String(expanded));
    };

    for (const [id, branch] of branches) {
        setExpanded(branch, saved.has(id) || branch.item.classList.contains('open'));
        branch.link.setAttribute('role', 'button');
        branch.link.addEventListener('keydown', (event) => {
            if (event.key !== ' ' || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (!event.repeat) branch.link.click();
        });
        branch.link.addEventListener('click', (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const expanded = !branch.item.classList.contains('open');
            setExpanded(branch, expanded);
            if (expanded) {
                for (let parent = id; parent; parent = parent.includes(':') ? parent.slice(0, parent.lastIndexOf(':')) : '') {
                    saved.add(parent);
                }
            } else {
                for (const entry of saved) {
                    if (entry === id || entry.startsWith(id + ':')) saved.delete(entry);
                }
                for (const [childId, child] of branches) {
                    if (childId.startsWith(id + ':')) setExpanded(child, false);
                }
            }
            try {
                window.localStorage.setItem(key, JSON.stringify([...saved]));
            } catch {
                // The change still applies to the current page.
            }
        });
    }
})();
