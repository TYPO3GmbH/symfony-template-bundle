/*
 * A button with "data-copy-code" copies the code of the <pre> beside it and
 * says so for a moment.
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
    const label = button.querySelector('span');
    const text = label ? label.textContent : '';
    try {
        await navigator.clipboard.writeText(code.textContent);
        if (label) {
            label.textContent = 'Copied';
        }
    } catch {
        if (label) {
            label.textContent = 'Not copied';
        }
    }
    window.setTimeout(() => {
        if (label) {
            label.textContent = text;
        }
    }, 1500);
});
