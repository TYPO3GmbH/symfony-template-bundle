/*
 * Close a menu (details.details-menu) like a dropdown: a click outside it
 * or Escape closes it, so does opening another menu, a click outside the
 * first one. The menu needs no attribute and the application no own
 * script.
 *
 * - A click outside a menu that someone opened closes it. A click inside,
 *   also on a choice, leaves it to the page: a choice that leads to
 *   another page or sends a form ends the menu anyway.
 * - Escape closes the open menu the focus is in and puts the focus on its
 *   summary.
 * - A menu the page renders open, like a demo of the styleguide, stays
 *   open until someone closes it.
 */
const MENU = 'details.details-menu';

// The menus someone opened with their summary
const opened = new Set();

document.addEventListener('click', (event) => {
    // By the path of the click: a part that drew itself anew no longer has
    // the element that was clicked
    const path = event.composedPath();
    opened.forEach((menu) => {
        if (!path.includes(menu) || !menu.isConnected) {
            menu.removeAttribute('open');
            opened.delete(menu);
        }
    });
    const summary = event.target instanceof Element ? event.target.closest('summary') : null;
    const menu = summary ? summary.parentElement : null;
    if (menu && menu.matches(MENU)) {
        // The click opens it: the browser sets "open" after this listener
        if (menu.open) {
            opened.delete(menu);
        } else {
            opened.add(menu);
        }
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !(event.target instanceof Element)) {
        return;
    }
    const menu = event.target.closest(`${MENU}[open]`);
    if (menu) {
        menu.removeAttribute('open');
        opened.delete(menu);
        menu.querySelector('summary')?.focus();
    }
});
