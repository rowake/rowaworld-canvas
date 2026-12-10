document.querySelectorAll('.dw__toc').forEach((toc) => {

    const infoBar = document.getElementById('rowaworld-canvas-sticky-info');
    const content = document.getElementById('dokuwiki__content');
    const entries = Array.from(toc.querySelectorAll('a[href^="#"]')).flatMap((link) => {
        let id = link.hash.slice(1);
        try {
            id = decodeURIComponent(id);
        } catch {
            // A literal percent sign can occur in plugin-generated anchors.
        }
        const heading = document.getElementById(id);
        return heading && content.contains(heading) ? [{ link, heading }] : [];
    });
    if (!entries.length) return;

    let activeLink;
    let frame = null;

    const refresh = () => {
        frame = null;
        const anchorOffset = parseFloat(getComputedStyle(entries[0].heading).scrollMarginTop) || 0;
        const readingLine = Math.max(infoBar.getBoundingClientRect().bottom + 32, anchorOffset + 1);
        let current;
        for (const { link, heading } of entries) {
            if (heading.getBoundingClientRect().top <= readingLine) current = link;
        }

        if (current !== activeLink) {
            activeLink?.removeAttribute('aria-current');
            current?.setAttribute('aria-current', 'location');
            activeLink = current;
        }
    };

    const schedule = () => {
        if (frame === null) frame = requestAnimationFrame(refresh);
    };

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    window.addEventListener('load', schedule, { once: true });
    new ResizeObserver(schedule).observe(content);
    schedule();
});
