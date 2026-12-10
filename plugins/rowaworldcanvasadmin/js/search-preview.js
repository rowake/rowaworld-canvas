const searchSettings = document.querySelector('[data-search-settings]');
const searchReset = searchSettings?.querySelector('[data-search-reset]');

if (searchReset) {
    searchReset.addEventListener('click', () => {
        for (const input of searchSettings.querySelectorAll('[data-search-default]:enabled')) {
            if (input.type === 'checkbox') input.checked = input.dataset.searchDefault === '1';
            else input.value = input.dataset.searchDefault;
        }
    });
    searchReset.hidden = false;
}
