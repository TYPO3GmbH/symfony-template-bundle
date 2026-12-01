/**
 * Opens a search dialog of @Template/search/dialog.html.twig with its toggle,
 * a link with the class "js-search-dialog-toggle" whose aria-controls names
 * the dialog, see MenuBuilder::addSearchItem(), or with Ctrl+K (Cmd+K on
 * macOS). Escape and a click on the backdrop close it. Without support for
 * <dialog> the toggle stays a link to the search page.
 */
(function () {
    'use strict';

    const isMac = /Mac|iPhone|iPad/.test(navigator.platform);

    function isShortcut(event) {
        return event.key && event.key.toLowerCase() === 'k' && !event.altKey && !event.shiftKey
            && (isMac ? event.metaKey && !event.ctrlKey : event.ctrlKey && !event.metaKey);
    }

    function init() {
        const toggles = Array.from(document.querySelectorAll('.js-search-dialog-toggle'))
            .filter(function (toggle) {
                const dialog = document.getElementById(toggle.getAttribute('aria-controls'));
                return dialog && typeof dialog.showModal === 'function';
            });
        if (toggles.length === 0) {
            return;
        }
        // The shortcut opens the dialog of the first toggle
        const shortcutDialog = document.getElementById(toggles[0].getAttribute('aria-controls'));
        const shortcut = isMac ? '⌘K' : 'Ctrl+K';

        function setExpanded(dialog, expanded) {
            toggles.forEach(function (toggle) {
                if (toggle.getAttribute('aria-controls') === dialog.id) {
                    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                }
            });
        }

        function open(dialog) {
            const field = dialog.querySelector('input');
            if (!dialog.open) {
                dialog.showModal();
                setExpanded(dialog, true);
            }
            if (field) {
                field.focus();
                field.select();
            }
        }

        toggles.forEach(function (toggle) {
            const dialog = document.getElementById(toggle.getAttribute('aria-controls'));
            if (dialog === shortcutDialog) {
                toggle.title = toggle.title ? toggle.title + ' (' + shortcut + ')' : shortcut;
                toggle.setAttribute('aria-keyshortcuts', isMac ? 'Meta+K' : 'Control+K');
            }
            toggle.setAttribute('aria-haspopup', 'dialog');
            toggle.addEventListener('click', function (event) {
                // A click with a modifier opens the search page, in a new tab for example
                if (event.ctrlKey || event.metaKey || event.shiftKey) {
                    return;
                }
                event.preventDefault();
                open(dialog);
            });
            if (!dialog.dataset.searchDialog) {
                dialog.dataset.searchDialog = 'ready';
                dialog.addEventListener('close', function () {
                    setExpanded(dialog, false);
                });
                // A click on the backdrop lands on the dialog element itself
                dialog.addEventListener('click', function (event) {
                    if (event.target === dialog) {
                        dialog.close();
                    }
                });
            }
        });

        document.addEventListener('keydown', function (event) {
            if (isShortcut(event)) {
                event.preventDefault();
                open(shortcutDialog);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
