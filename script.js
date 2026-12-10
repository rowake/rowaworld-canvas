/* Included in the standard DokuWiki JavaScript bundle. */
(() => {
    function loadFeatureScripts() {
        const manifest = document.body.dataset.canvasFeatureScripts;
        if (!manifest) return;

        // The sidebar preview can enable its tooltips after the page loads.
        const hasTooltips = () => document.querySelector(
            '[data-canvas-tooltip]:not([data-canvas-tooltip=""]), [data-sidebar-mobile-preview]'
        );
        const targets = {
            bootstrap: () => !window.bootstrap && (hasTooltips() || document.querySelector(
                '[data-bs-toggle], [data-bs-dismiss], [data-bs-ride], [data-bs-spy], [data-bs-slide], [data-bs-slide-to]'
            )),
            'external-links': () => Array.from(
                document.querySelectorAll('#dokuwiki__content a.urlextern[href]')
            ).some(link => link.origin !== window.location.origin && ['http:', 'https:'].includes(link.protocol)),
            tooltips: hasTooltips,
            'external-media': () => document.querySelector('[data-canvas-external-media]'),
            'gallery-dialog': () => document.querySelector('[data-canvas-gallery-dialog]')
                && document.querySelector('[data-canvas-gallery-image]'),
            'code-blocks': () => document.querySelector('[data-canvas-page-content] :is(pre.code, pre.file)'),
            tables: () => document.querySelector('[data-canvas-page-content] div.table > table.inline'),
            sitemap: () => document.querySelector(
                '#canvas-sitemap-tree[data-remember-branches] li:has(> ul) > .li > a[data-branch]'
            ),
        };

        for (const [feature, url] of Object.entries(JSON.parse(manifest))) {
            if (!targets[feature]()) continue;
            const script = document.createElement('script');
            script.src = url;
            script.async = false;
            document.head.append(script);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadFeatureScripts, { once: true });
    } else {
        loadFeatureScripts();
    }
})();
