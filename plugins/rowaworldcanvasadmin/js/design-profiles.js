for (const opener of document.querySelectorAll('[data-canvas-profile-dialog-open]')) {
    const dialog = document.getElementById(opener.dataset.canvasProfileDialogOpen);
    const cancel = dialog.querySelector('[data-canvas-profile-dialog-cancel]');
    opener.addEventListener('click', () => dialog.showModal());
    cancel.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => dialog.querySelector('form').reset());
}
