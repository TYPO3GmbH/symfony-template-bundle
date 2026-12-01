/*
 * A button with "data-copy-code" copies the code of the <pre> beside it and
 * says so for a moment with its label and the class "is-copied", see the
 * .code-copy of the code box.
 */
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy-code]');
    if (!button) {
        return;
    }
    const code = button.parentElement.querySelector('pre code, pre');
    if (!code || !navigator.clipboard) {
        return;
    }
    // The icon is a span, too: the label is the one that is not
    const label = button.querySelector(':scope > span:not(.icon)');
    const text = label ? label.textContent : '';
    try {
        await navigator.clipboard.writeText(code.textContent);
        if (label) {
            label.textContent = 'Copied';
        }
        button.classList.add('is-copied');
    } catch {
        if (label) {
            label.textContent = 'Not copied';
        }
    }
    window.setTimeout(() => {
        button.classList.remove('is-copied');
        if (label) {
            label.textContent = text;
        }
    }, 1500);
});
