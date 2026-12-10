(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let resetTimer;

    document.querySelectorAll('.dw__toc').forEach((toc) => toc.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        if (!link?.hash || reducedMotion.matches || event.defaultPrevented || event.button !== 0
            || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        // Let the browser handle the fragment, focus and history as usual.
        root.classList.add('canvas-toc-smooth-scroll');
        clearTimeout(resetTimer);
        resetTimer = setTimeout(() => root.classList.remove('canvas-toc-smooth-scroll'), 0);
    }));
})();
