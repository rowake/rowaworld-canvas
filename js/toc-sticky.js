(() => {
    const infoBar = document.getElementById('rowaworld-canvas-sticky-info');
    const toc = document.querySelector('.canvas-toc-sticky');
    const content = document.getElementById('dokuwiki__content');

    const updateOffsets = () => {
        const infoHeight = infoBar.offsetHeight;
        const tocHeight = toc.offsetHeight;
        toc.style.setProperty('--canvas-toc-info-height', `${infoHeight}px`);
        content.style.setProperty('--canvas-toc-anchor-offset', tocHeight ? `${infoHeight + tocHeight + 8}px` : '0px');
    };

    const observer = new ResizeObserver(updateOffsets);
    observer.observe(infoBar);
    observer.observe(toc);
    updateOffsets();
})();
