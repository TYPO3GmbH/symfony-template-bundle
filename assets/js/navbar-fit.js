// Keeps the main navigation on one line above its breakpoint. Items that don't
// fit move, from the end, into a "More" dropdown. If even that doesn't fit, the
// navbar collapses behind the toggler as it does below the breakpoint.
//
// The layout includes this file right after the navbar without `defer`, so
// the check runs before the browser first paints the header. It avoids
// language features that make Babel add core-js polyfills for the old
// browsers in `browserslist`, to keep this blocking file small.

var collapsedClass = 'navbar-breakpoint-collapsed';
var breakpointPrefix = 'navbar-breakpoint-';

function navbarOverflows(navbar) {
    var container = navbar.querySelector('.container');
    var contentRight = container.getBoundingClientRect().right
        - parseFloat(window.getComputedStyle(container).paddingRight);
    // Measured on the items, not on their links: applications may give a link
    // negative margins to enlarge its click area, so the link itself sticks
    // out of its item and its content out of the link, although all fits.
    var items = navbar.querySelectorAll('.navbar-nav > .nav-item');
    for (var i = 0; i < items.length; i++) {
        var itemRight = items[i].getBoundingClientRect().right;
        if (itemRight > contentRight + 1) {
            return true;
        }
        var contents = items[i].querySelectorAll('.nav-item > .nav-link > *');
        for (var k = 0; k < contents.length; k++) {
            if (contents[k].getBoundingClientRect().right > itemRight + 1) {
                return true;
            }
        }
    }
    // Adjacent menus, like the main and the profile menu, keep at least the
    // gap that separates the items within a menu.
    var navs = navbar.querySelectorAll('.navbar-collapse > .navbar-nav');
    for (var j = 1; j < navs.length; j++) {
        var minGap = parseFloat(window.getComputedStyle(navs[j - 1]).columnGap) || 0;
        var gap = navs[j].getBoundingClientRect().left - navs[j - 1].getBoundingClientRect().right;
        if (gap < minGap - 1) {
            return true;
        }
    }
    return false;
}

function childWithClass(element, className) {
    for (var i = 0; i < element.children.length; i++) {
        if (element.children[i].classList.contains(className)) {
            return element.children[i];
        }
    }
    return null;
}

// Builds the dropdown entries that stand in for a hidden top-level item.
function moreEntries(item) {
    var entries = document.createDocumentFragment();
    if (item.classList.contains('nav-item-divider')) {
        var divider = document.createElement('div');
        divider.className = 'dropdown-divider';
        entries.appendChild(divider);
        return entries;
    }
    var link = item.firstElementChild;
    var submenu = childWithClass(item, 'dropdown-menu');
    if (!link) {
        return entries;
    }
    if (submenu) {
        // Bootstrap has no nested dropdowns: the parent heads its children. A
        // parent with a page of its own stays a link, otherwise it is a heading.
        // Dividers around the group; the stylesheet hides those at the start,
        // at the end and next to another divider.
        var groupStart = document.createElement('div');
        groupStart.className = 'dropdown-divider';
        entries.appendChild(groupStart);
        var href = link.getAttribute('href');
        if (href && href !== '#') {
            var parentEntry = dropdownEntry(link);
            parentEntry.classList.add('dropdown-item-parent');
            entries.appendChild(parentEntry);
        } else {
            var header = document.createElement('span');
            header.className = 'dropdown-header';
            header.textContent = link.textContent;
            entries.appendChild(header);
        }
        for (var i = 0; i < submenu.children.length; i++) {
            entries.appendChild(submenu.children[i].cloneNode(true));
        }
        var groupEnd = document.createElement('div');
        groupEnd.className = 'dropdown-divider';
        entries.appendChild(groupEnd);
        return entries;
    }
    entries.appendChild(dropdownEntry(link));
    return entries;
}

function dropdownEntry(link) {
    var entry = link.cloneNode(true);
    entry.removeAttribute('id');
    entry.removeAttribute('aria-expanded');
    entry.classList.remove('nav-link');
    entry.classList.remove('dropdown-toggle');
    entry.classList.add('dropdown-item');
    return entry;
}

function resetMore(state) {
    if (!state.more) {
        return;
    }
    state.more.hidden = true;
    state.moreLink.classList.remove('active');
    state.moreMenu.textContent = '';
    for (var i = 0; i < state.items.length; i++) {
        state.items[i].hidden = false;
    }
}

function fitNavbar(state) {
    var navbar = state.navbar;
    navbar.classList.remove(collapsedClass);
    navbar.classList.add(state.breakpointClass);
    resetMore(state);
    var toggler = navbar.querySelector('.navbar-toggler');
    if (toggler && window.getComputedStyle(toggler).display !== 'none') {
        // Already collapsed by the breakpoint itself.
        return;
    }
    if (!navbarOverflows(navbar)) {
        return;
    }
    if (state.more) {
        state.more.hidden = false;
        for (var i = state.items.length - 1; i >= 0; i--) {
            var item = state.items[i];
            item.hidden = true;
            state.moreMenu.insertBefore(moreEntries(item), state.moreMenu.firstChild);
            if (item.querySelector('.active')) {
                state.moreLink.classList.add('active');
            }
            if (!navbarOverflows(navbar)) {
                return;
            }
        }
        resetMore(state);
    }
    navbar.classList.remove(state.breakpointClass);
    navbar.classList.add(collapsedClass);
}

// Inserts the "More" item from its template into the first menu.
function createMore(navbar, state) {
    var template = navbar.querySelector('template.navbar-more-template');
    var nav = navbar.querySelector('.navbar-collapse > .navbar-nav');
    if (!template || !nav || !template.content) {
        return;
    }
    var items = [];
    for (var i = 0; i < nav.children.length; i++) {
        items[items.length] = nav.children[i];
    }
    var more = template.content.firstElementChild.cloneNode(true);
    more.hidden = true;
    nav.appendChild(more);
    state.items = items;
    state.more = more;
    state.moreLink = childWithClass(more, 'nav-link');
    state.moreMenu = childWithClass(more, 'dropdown-menu');
}

var navbars = [];
var candidates = document.querySelectorAll('.navbar-mainnavigation');
for (var i = 0; i < candidates.length; i++) {
    var classes = candidates[i].classList;
    for (var j = 0; j < classes.length; j++) {
        if (classes[j].indexOf(breakpointPrefix) === 0 && classes[j] !== collapsedClass
            && candidates[i].querySelector('.container')) {
            var state = { navbar: candidates[i], breakpointClass: classes[j], items: [], more: null };
            createMore(candidates[i], state);
            navbars[navbars.length] = state;
            break;
        }
    }
}

function fitNavbars() {
    for (var k = 0; k < navbars.length; k++) {
        fitNavbar(navbars[k]);
    }
}

var fitRequest = null;
window.addEventListener('resize', function () {
    window.cancelAnimationFrame(fitRequest);
    fitRequest = window.requestAnimationFrame(fitNavbars);
});
// The webfont is swapped in later and can change the width of the items.
if (document.fonts && document.fonts.addEventListener) {
    document.fonts.addEventListener('loadingdone', fitNavbars);
}
window.addEventListener('load', fitNavbars);
fitNavbars();
