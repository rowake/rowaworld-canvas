{
    const selector = '[data-canvas-tooltip]:not([data-canvas-tooltip=""])';
    let active;
    let hideTimer;

    function hide() {
        clearTimeout(hideTimer);
        const previous = active;
        active = undefined;
        previous?.instance.hide();
    }

    function deferHide() {
        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            if (active && !active.trigger.matches(':hover, :focus-within') && !active.tip?.matches(':hover')) hide();
        }, 160);
    }

    function show(trigger) {
        clearTimeout(hideTimer);
        if (active?.trigger === trigger) return;
        hide();
        const instance = bootstrap.Tooltip.getOrCreateInstance(trigger, {
            animation: false,
            container: 'body',
            customClass: 'canvas-ui-tooltip d-print-none',
            placement: 'bottom',
            title: () => trigger.dataset.canvasTooltip,
            trigger: 'manual'
        });
        instance.show();
        const tip = document.getElementById(trigger.getAttribute('aria-describedby'));
        if (!tip) return;
        active = { trigger, instance, tip };
        tip.addEventListener('pointerenter', () => clearTimeout(hideTimer));
        tip.addEventListener('pointerleave', deferHide);
    }

    document.addEventListener('focus', event => {
        const trigger = event.target instanceof Element ? event.target.closest(selector) : null;
        if (trigger) show(trigger);
    }, true);
    document.addEventListener('blur', event => {
        if (active?.trigger.contains(event.target)) deferHide();
    }, true);
    document.addEventListener('pointerover', event => {
        const trigger = event.target.closest(selector);
        if (trigger && event.pointerType !== 'touch' && !trigger.contains(event.relatedTarget)) show(trigger);
    });
    document.addEventListener('pointerout', event => {
        if (active?.trigger.contains(event.target) && !active.trigger.contains(event.relatedTarget)) deferHide();
    });
    document.addEventListener('click', event => {
        if (active?.trigger.contains(event.target)) hide();
    }, true);
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !active) return;
        if (active.trigger.contains(event.target)) event.stopPropagation();
        hide();
    }, true);
}
