for (const [index, block] of [...document.querySelectorAll('[data-canvas-external-media]')].entries()) {
    const open = block.querySelector('[data-canvas-media-open]');
    const confirmation = block.querySelector('[data-canvas-media-confirmation]');
    const confirm = block.querySelector('[data-canvas-media-confirm]');
    const cancel = block.querySelector('[data-canvas-media-cancel]');
    const notice = confirmation.querySelector('[data-canvas-media-notice]');
    const status = block.querySelector('[data-canvas-media-status]');
    notice.id = 'canvas-media-notice-' + index;
    confirm.setAttribute('aria-describedby', notice.id);
    open.hidden = false;
    open.addEventListener('click', () => {
        status.textContent = '';
        open.hidden = true;
        confirmation.hidden = false;
        confirm.focus();
    });
    const closeConfirmation = () => {
        confirmation.hidden = true;
        open.hidden = false;
        open.focus();
        status.textContent = block.dataset.canvasMediaCancelled;
    };
    cancel.addEventListener('click', closeConfirmation);
    confirmation.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        event.preventDefault();
        event.stopPropagation();
        closeConfirmation();
    });
    confirm.addEventListener('click', () => {
        const tag = block.dataset.canvasExternalMedia;
        const url = new URL(block.dataset.canvasMediaUrl);
        if (!['img', 'video', 'audio', 'iframe'].includes(tag) || !['https:', 'http:'].includes(url.protocol)) return;
        if (tag === 'iframe' && (url.protocol !== 'https:'
            || !['www.youtube-nocookie.com', 'player.vimeo.com'].includes(url.hostname))) return;

        const player = document.createElement(tag);
        const label = block.dataset.canvasMediaLabel;
        if (tag === 'iframe') {
            player.title = label;
            player.referrerPolicy = 'strict-origin-when-cross-origin';
            player.allow = 'fullscreen; picture-in-picture; encrypted-media';
            player.allowFullscreen = true;
            player.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation allow-popups');
        } else if (tag === 'img') {
            player.alt = label;
            player.referrerPolicy = 'no-referrer';
            player.tabIndex = -1;
        } else {
            player.controls = true;
            player.preload = 'metadata';
            if (label) player.setAttribute('aria-label', label);
        }
        for (const dimension of ['width', 'height']) {
            const value = Number(dimension === 'width' ? block.dataset.canvasMediaWidth : block.dataset.canvasMediaHeight);
            if (tag !== 'audio' && value > 0) player[dimension] = value;
        }
        block.querySelector('[data-canvas-media-placeholder]').replaceWith(player);
        player.src = url.href;
        player.focus();
        status.textContent = block.dataset.canvasMediaApproved;
    }, { once: true });
}
