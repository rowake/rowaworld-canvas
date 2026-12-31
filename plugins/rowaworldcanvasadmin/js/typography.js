const googleFontPicker = document.querySelector('[data-google-font-picker]');
if (googleFontPicker) {
    const select = googleFontPicker.querySelector('select');
    const preview = googleFontPicker.querySelector('[data-google-font-preview]');

    const updatePreview = () => {
        preview.classList.toggle('disabled', !select.value);
        if (select.value) {
            preview.href = 'https://fonts.google.com/specimen/' + encodeURIComponent(select.value).replace(/%20/g, '+');
            preview.removeAttribute('aria-disabled');
        } else {
            preview.removeAttribute('href');
            preview.setAttribute('aria-disabled', 'true');
        }
    };

    select.addEventListener('change', updatePreview);
    updatePreview();
}

const fontForm = document.querySelector('[data-canvas-font-form]');
if (fontForm) {
    const select = fontForm.querySelector('[data-font-family]');
    const fallbackSelect = fontForm.querySelector('[data-font-fallback]');
    const preview = fontForm.querySelector('[data-font-preview]');
    const reset = fontForm.querySelector('[data-font-reset]');
    const licenses = fontForm.querySelectorAll('[data-font-license]');
    const metrics = fontForm.querySelectorAll('[data-font-property]');
    const updatePreview = () => {
        const primary = select.selectedOptions[0].dataset;
        const fallback = fallbackSelect.selectedOptions[0].dataset.fontStack;
        preview.style.fontFamily = fallback && select.value !== fallbackSelect.value
            ? primary.fontPrimary + ', ' + fallback
            : primary.fontStack;
        for (const license of licenses) license.hidden = license.dataset.fontLicense !== select.value;
    };
    select.addEventListener('change', updatePreview);
    fallbackSelect.addEventListener('change', updatePreview);
    reset?.addEventListener('click', () => {
        if (!select.disabled) select.value = reset.dataset.fontReset;
        if (!fallbackSelect.disabled) fallbackSelect.value = reset.dataset.fallbackReset;
        updatePreview();
    });
    const updateMetric = input => {
        if (input.validity.valid) {
            preview.style.setProperty(input.dataset.fontProperty, input.value === '' ? 'initial' : input.value + input.dataset.fontUnit);
        }
    };
    for (const input of metrics) input.addEventListener('input', () => updateMetric(input));
    fontForm.querySelector('[data-font-metrics-reset]')?.addEventListener('click', () => {
        for (const input of metrics) {
            if (input.disabled) continue;
            input.value = input.dataset.fontDefault;
            updateMetric(input);
        }
    });
}

for (const row of document.querySelectorAll('[data-typography-row]')) {
    const inputs = row.querySelectorAll('[data-typography-property]');
    const preview = row.querySelector('[data-typography-preview]');
    const formContext = preview.hasAttribute('data-typography-form-model')
        ? row.closest('form').querySelector('[data-typography-form-context]')
        : null;
    const update = input => {
        if (input.validity.valid) {
            const value = input.selectedOptions?.[0]?.dataset.typographyValue ?? input.value;
            const property = input.dataset.typographyProperty;
            const cssValue = value ? value + input.dataset.typographyUnit : '';
            preview.style.setProperty(property, cssValue);
            formContext?.style.setProperty(property, cssValue);
        }
    };
    for (const input of inputs) input.addEventListener('input', () => update(input));
    row.querySelector('[data-typography-reset]')?.addEventListener('click', () => {
        for (const input of inputs) {
            if (input.disabled) continue;
            input.value = input.dataset.typographyDefault ?? '';
            update(input);
        }
    });
}
