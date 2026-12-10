(() => {
    const dialog = document.querySelector('[data-canvas-gallery-dialog]');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const galleryLink = '[data-canvas-gallery-image]';
    const image = dialog.querySelector('[data-gallery-original]');
    const caption = dialog.querySelector('[data-gallery-caption]');
    const previous = dialog.querySelector('[data-gallery-previous]');
    const next = dialog.querySelector('[data-gallery-next]');
    const status = dialog.querySelector('[data-gallery-status]');
    let links = [];
    let index = 0;
    let opener;

    function showImage(position) {
        index = (position + links.length) % links.length;
        const link = links[index];
        const item = link.closest('.canvas-gallery-item');
        const title = document.createElement('strong');
        title.textContent = item.querySelector('[data-canvas-gallery-title]').textContent;
        const details = item.querySelector('figcaption');
        caption.replaceChildren(title, ...Array.from(details?.childNodes ?? [], (node) => node.cloneNode(true)));
        status.classList.add('visually-hidden');
        status.textContent = dialog.open
            ? status.dataset.position.replace('{current}', String(index + 1)).replace('{total}', String(links.length))
                .replace('{title}', () => title.textContent.trim())
            : '';
        image.hidden = true;
        image.alt = link.querySelector('img').alt;
        image.src = link.href;
        previous.hidden = next.hidden = links.length < 2;
    }

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || dialog.open) return;
        const link = event.target.closest(galleryLink);
        const gallery = link?.closest('.canvas-gallery');
        if (!gallery) return;
        event.preventDefault();
        opener = link;
        links = Array.from(gallery.querySelectorAll(galleryLink));
        showImage(links.indexOf(link));
        dialog.showModal();
    });

    image.addEventListener('load', () => { image.hidden = false; });
    image.addEventListener('error', () => {
        if (!dialog.open) return;
        status.classList.remove('visually-hidden');
        status.textContent = status.dataset.message;
    });
    previous.addEventListener('click', () => showImage(index - 1));
    next.addEventListener('click', () => showImage(index + 1));
    dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('keydown', (event) => {
        if (links.length < 2 || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        showImage(index + (event.key === 'ArrowRight' ? 1 : -1));
    });
    dialog.addEventListener('close', () => {
        image.removeAttribute('src');
        opener?.focus({preventScroll: true});
    });
})();
