{
    const content = document.querySelector('[data-canvas-page-content]');
    const languageNames = { bash: 'Bash', css: 'CSS', html4strict: 'HTML', javascript: 'JavaScript', php: 'PHP', python: 'Python', sql: 'SQL', xml: 'XML' };

    for (const block of content?.querySelectorAll('pre.code, pre.file') ?? []) {
        const output = block.closest('.wrap_canvas-console-output');
        const command = block.closest('.wrap_canvas-console-command');
        const language = [...block.classList].find(name => name !== 'code' && name !== 'file');
        const languageLabel = Object.hasOwn(languageNames, language) ? languageNames[language] : language;
        const label = output ? content.dataset.canvasConsoleOutput
            : command ? content.dataset.canvasConsoleCommand : languageLabel;

        if (output) block.classList.add('console-output');
        if (label) {
            const heading = document.createElement('p');
            heading.className = 'canvas-code-label';
            heading.textContent = label;
            block.before(heading);
        }

        // GeSHi inserts a non-breaking space as a placeholder for an empty numbered line.
        // DokuWiki's native copy action reads each line's innerText.
        for (const line of block.querySelectorAll('ol > li > div')) {
            if (line.innerHTML === '&nbsp;') line.textContent = '';
        }
    }
}
