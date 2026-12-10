for (const button of document.querySelectorAll('[data-canvas-error-back]')) {
    if (!document.referrer || history.length < 2) continue;

    const previous = new URL(document.referrer);
    const samePage = previous.pathname === location.pathname && previous.search === location.search;
    if (previous.origin !== location.origin || samePage) continue;

    button.hidden = false;
    button.addEventListener('click', () => history.back());
}
