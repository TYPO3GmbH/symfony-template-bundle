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
