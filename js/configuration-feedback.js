window.addEventListener('load', () => {
    const feedback = document.querySelector('[data-canvas-configuration-feedback]');
    if (!feedback) return;
    const isError = Boolean(feedback.querySelector('.error'));
    const activeElement = document.activeElement;
    if (activeElement === document.body || activeElement?.matches('[data-canvas-anchor-focus]:target')) {
        feedback.focus({ preventScroll: true });
        feedback.scrollIntoView({ block: 'center' });
    }

    const announcement = document.createElement('div');
    announcement.className = 'visually-hidden';
    announcement.setAttribute('role', isError ? 'alert' : 'status');
    feedback.after(announcement);

    // Let assistive technology register the live region before it receives the message.
    setTimeout(() => {
        announcement.textContent = feedback.textContent.trim();
    }, 650);
});
