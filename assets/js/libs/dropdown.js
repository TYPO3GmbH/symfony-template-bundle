// A .datatable scrolls horizontally, which clips any dropdown menu inside it.
// The fixed Popper strategy positions the menu relative to the viewport instead.
const TOGGLE_IN_DATATABLE = '.datatable [data-bs-toggle="dropdown"]';

function useFixedStrategy(event) {
    const toggle = event.target.closest?.(TOGGLE_IN_DATATABLE);
    if (toggle && !toggle.hasAttribute('data-bs-popper-config')) {
        toggle.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
    }
}

// Bootstrap creates the dropdown in a capture listener on document, so this
// listens on window, whose capture phase runs first. Covers dropdowns added to
// the DOM later. An existing popper config is kept.
window.addEventListener('click', useFixedStrategy, true);
window.addEventListener('keydown', useFixedStrategy, true);

// "Show more" in a dropdown: the button shows and hides the items of its
// menu that are collapsed (.is-collapsible). The click stops here, so
// Bootstrap does not close the menu.
window.addEventListener('click', function (event) {
    const button = event.target.closest?.('[data-dropdown-more]');
    if (!button) {
        return;
    }
    event.preventDefault();
    event.stopPropagation();
    const menu = button.closest('.dropdown-menu');
    const expanded = button.getAttribute('aria-expanded') !== 'true';
    button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    menu?.classList.toggle('is-expanded', expanded);
}, true);

// A click on a part of a menu with `data-dropdown-keep`, such as a choice
// of several or a daypicker, leaves the menu open. The part handles the
// click first; the menu then stops it before Bootstrap, which listens on
// the document, closes the menu. The path of a click is fixed when it
// starts, so this also works when the part draws itself anew.
window.addEventListener('click', function (event) {
    const menu = event.target.closest?.('[data-dropdown-keep]')?.closest('.dropdown-menu');
    if (!menu) {
        return;
    }
    const stop = (bubbling) => bubbling.stopPropagation();
    menu.addEventListener('click', stop, { once: true });
    setTimeout(() => menu.removeEventListener('click', stop));
}, true);
