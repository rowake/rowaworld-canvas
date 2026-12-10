const printForm = document.querySelector('[data-canvas-print-form]');
const printReset = printForm?.querySelector('[data-canvas-print-reset]');

if (printReset) {
    printReset.hidden = false;
    printReset.addEventListener('click', () => {
        for (const field of printForm.querySelectorAll('[data-default-value]:enabled')) {
            field.value = field.dataset.defaultValue;
        }
    });
}
