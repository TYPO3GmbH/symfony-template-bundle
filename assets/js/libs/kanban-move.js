/*
 * Move the cards of a kanban board between its columns, with the mouse or
 * the keyboard. The board says what the server needs, the script does the
 * rest: no own script in the application.
 *
 * Opt-in: only a board with data-kanban-move moves its cards. Without it
 * the script leaves the board alone, also when its cards carry a URL.
 *
 *   <div class="kanban" data-kanban-move data-kanban-csrf="{{ csrf_token('kanban-move') }}">
 *       <section class="kanban-column" data-kanban-column="READY" aria-label="Ready">
 *           <h3 class="kanban-column-title">Ready <span class="kanban-column-count">2</span></h3>
 *           <p class="kanban-column-empty" hidden>Nothing here yet</p>
 *           <ul class="kanban-cards">
 *               <li class="kanban-card" data-kanban-move-url="/question/42/move">...</li>
 *           </ul>
 *       </section>
 *   </div>
 *
 * - data-kanban-column on a column: the value the server gets for it, for
 *   example a status. Only cards with data-kanban-move-url move.
 * - Render both the list and the empty text in every column; the script
 *   sets `hidden` on the one that does not fit.
 * - A move sends POST to the URL of the card, as a form:
 *   `column=<data-kanban-column>&_token=<data-kanban-csrf>` (without
 *   _token when the board has none), with `X-Requested-With:
 *   XMLHttpRequest`. Any 2xx answer moves the card; anything else, or no
 *   answer, puts it back where it was, with a note in a .toast-stack.
 *   data-kanban-move-error on the board replaces the text of the note.
 * - The script adds 1 to the .kanban-column-count of the new column and
 *   takes 1 from the old one, and takes it back when the move fails.
 * - The card fires, bubbling: `kanban:move` before the request (cancelable:
 *   preventDefault() puts the card back and sends nothing),
 *   `kanban:moved` after a 2xx and `kanban:move-failed` after an error.
 *   event.detail holds { card, from, to, column } and the `response` or
 *   the `error`.
 * - Keyboard: a card takes the focus. Space or Enter lifts it, the left
 *   and right arrows carry it to the next column, Space or Enter drops it,
 *   Escape puts it back. A live region tells a screen reader each step.
 *
 * The order in a column is not sent: a card dropped on its own column goes
 * back to where it was.
 */
const BOARD = '.kanban[data-kanban-move]';
const COLUMN = '[data-kanban-column]';
const CARD = '[data-kanban-move-url]';
const ERROR = 'The card could not be moved. It is back in “%from%”.';

let drag = null;
let grab = null;

// The column of a board that moves its cards, or null
function columnOf(element) {
    const column = element.closest(COLUMN);

    return column && column.closest(BOARD) ? column : null;
}

function listOf(column) {
    return column.querySelector('.kanban-cards');
}

function nameOf(column) {
    if (column.hasAttribute('aria-label')) {
        return column.getAttribute('aria-label');
    }
    const title = column.querySelector('.kanban-column-title');
    if (!title) {
        return column.dataset.kanbanColumn;
    }
    const copy = title.cloneNode(true);
    copy.querySelectorAll('.kanban-column-count').forEach((count) => count.remove());

    return copy.textContent.trim();
}

function titleOf(card) {
    const title = card.querySelector('.kanban-card-title');

    return (title ? title.textContent : card.textContent).trim().replace(/\s+/g, ' ');
}

function cardsOf(column) {
    return Array.from(column.querySelectorAll(CARD));
}

// The list and the empty text: whichever fits the cards the column holds now
function refresh(column) {
    const list = listOf(column);
    const empty = column.querySelector('.kanban-column-empty');
    const filled = column.querySelector('.kanban-card') !== null;
    if (list) {
        list.hidden = !filled;
    }
    if (empty) {
        empty.hidden = filled;
    }
}

function count(column, delta) {
    const counter = column.querySelector('.kanban-column-count');
    if (!counter) {
        return;
    }
    const value = parseInt(counter.textContent, 10);
    if (!Number.isNaN(value)) {
        counter.textContent = String(Math.max(0, value + delta));
    }
}

function place(card, column, before = null) {
    const from = columnOf(card);
    const list = listOf(column);
    if (!list) {
        return;
    }
    list.insertBefore(card, before);
    refresh(column);
    if (from && from !== column) {
        refresh(from);
    }
}

// Where a card was, to put it back
function remember(card) {
    return { column: columnOf(card), next: card.nextElementSibling };
}

function restore(card, origin) {
    const next = origin.next && origin.next.parentElement === listOf(origin.column) ? origin.next : null;
    place(card, origin.column, next);
}

function announce(board, text) {
    let region = board.querySelector(':scope > .kanban-live');
    if (!region) {
        region = document.createElement('div');
        region.className = 'kanban-live visually-hidden';
        region.setAttribute('aria-live', 'polite');
        board.prepend(region);
    }
    region.textContent = text;
}

function fail(board, from) {
    let stack = document.querySelector('.toast-stack[data-kanban-toasts]');
    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'toast-stack';
        stack.dataset.kanbanToasts = '';
        document.body.append(stack);
    }
    const note = document.createElement('div');
    note.className = 'toast-note toast-note-danger';
    note.setAttribute('role', 'alert');
    const text = document.createElement('span');
    text.textContent = (board.dataset.kanbanMoveError || ERROR).replace('%from%', nameOf(from));
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'toast-note-close';
    close.setAttribute('aria-label', 'Close');
    close.addEventListener('click', () => note.remove());
    note.append(text, close);
    stack.append(note);
}

function emit(card, name, detail, cancelable = false) {
    return card.dispatchEvent(new CustomEvent(name, { bubbles: true, cancelable, detail }));
}

// The card stands in its new column: tell the server, or put it back
async function commit(card, origin) {
    const board = card.closest(BOARD);
    const from = origin.column;
    const to = columnOf(card);
    if (!to || to === from) {
        restore(card, origin);
        return;
    }
    const detail = { card, from, to, column: to.dataset.kanbanColumn };
    if (!emit(card, 'kanban:move', detail, true)) {
        restore(card, origin);
        return;
    }
    count(to, 1);
    count(from, -1);
    card.classList.add('is-moving');
    card.setAttribute('aria-busy', 'true');

    const body = new URLSearchParams({ column: detail.column });
    if (board.dataset.kanbanCsrf) {
        body.set('_token', board.dataset.kanbanCsrf);
    }
    let response = null;
    let error = null;
    try {
        response = await fetch(card.dataset.kanbanMoveUrl, {
            method: 'POST',
            body,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        });
        if (!response.ok) {
            error = new Error(`HTTP ${response.status}`);
        }
    } catch (exception) {
        error = exception;
    }
    card.classList.remove('is-moving');
    card.removeAttribute('aria-busy');

    if (!error) {
        announce(board, `${titleOf(card)} moved to ${nameOf(to)}.`);
        emit(card, 'kanban:moved', { ...detail, response });
        return;
    }
    // The note of the error (role="alert") tells that the card is back
    announce(board, '');
    const focused = document.activeElement === card;
    restore(card, origin);
    count(to, -1);
    count(from, 1);
    if (focused) {
        card.focus();
    }
    fail(board, from);
    emit(card, 'kanban:move-failed', { ...detail, response, error });
}

// Mouse: the card follows the pointer from column to column
function cardBelow(column, y) {
    return cardsOf(column).find((card) => {
        if (drag && card === drag.card) {
            return false;
        }
        const box = card.getBoundingClientRect();

        return y < box.top + box.height / 2;
    }) || null;
}

// The column of the board a card would land in, or none
function target(board, column) {
    board.querySelectorAll('.kanban-column.is-drop-target').forEach((other) => {
        if (other !== column) {
            other.classList.remove('is-drop-target');
        }
    });
    if (column) {
        column.classList.add('is-drop-target');
    }
}

// The board shows its columns as drop zones while one of its cards moves
function carrying(card, on) {
    const board = card.closest(BOARD);
    if (!board) {
        return;
    }
    board.classList.toggle('is-carrying', on);
    if (!on) {
        target(board, null);
    }
}

document.addEventListener('dragstart', (event) => {
    const card = event.target instanceof Element ? event.target.closest(CARD) : null;
    if (!card || !columnOf(card) || card.classList.contains('is-moving')) {
        return;
    }
    drag = { card, origin: remember(card), dropped: false };
    carrying(card, true);
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', titleOf(card));
    // After the browser took the picture of the card
    window.requestAnimationFrame(() => {
        if (drag && drag.card === card) {
            card.classList.add('is-dragging');
        }
    });
});

document.addEventListener('dragover', (event) => {
    if (!drag) {
        return;
    }
    const column = event.target instanceof Element ? columnOf(event.target) : null;
    if (!column || column.closest(BOARD) !== drag.card.closest(BOARD)) {
        target(drag.card.closest(BOARD), null);
        return;
    }
    event.preventDefault();
    event.dataTransfer.dropEffect = 'move';
    target(column.closest(BOARD), column);
    const before = cardBelow(column, event.clientY);
    if (drag.card.parentElement !== listOf(column) || drag.card.nextElementSibling !== before) {
        place(drag.card, column, before);
    }
});

document.addEventListener('drop', (event) => {
    if (!drag) {
        return;
    }
    event.preventDefault();
    drag.dropped = true;
});

document.addEventListener('dragend', () => {
    if (!drag) {
        return;
    }
    const { card, origin, dropped } = drag;
    drag = null;
    carrying(card, false);
    card.classList.remove('is-dragging');
    if (dropped) {
        commit(card, origin);
    } else {
        restore(card, origin);
    }
});

// Keyboard: lift, carry, drop
function lift(card) {
    grab = { card, origin: remember(card) };
    card.classList.add('is-grabbed');
    carrying(card, true);
    target(card.closest(BOARD), grab.origin.column);
    announce(card.closest(BOARD), `${titleOf(card)} lifted in ${nameOf(grab.origin.column)}. Left and right arrow to move, Space to drop, Escape to cancel.`);
}

function release(card, keep) {
    const { origin } = grab;
    grab = null;
    card.classList.remove('is-grabbed');
    carrying(card, false);
    if (keep) {
        commit(card, origin);
    } else {
        restore(card, origin);
        card.focus();
        announce(card.closest(BOARD), `${titleOf(card)} back in ${nameOf(origin.column)}.`);
    }
}

function carry(card, step) {
    const board = card.closest(BOARD);
    const columns = Array.from(board.querySelectorAll(COLUMN)).filter((column) => column.closest(BOARD) === board);
    const next = columns[columns.indexOf(columnOf(card)) + step];
    if (!next) {
        return;
    }
    place(card, next, listOf(next) ? listOf(next).firstElementChild : null);
    target(board, next);
    card.focus();
    next.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    announce(board, `In ${nameOf(next)}.`);
}

document.addEventListener('keydown', (event) => {
    const card = event.target instanceof Element ? event.target : null;
    if (!card || !card.matches(CARD) || !columnOf(card) || card.classList.contains('is-moving')) {
        return;
    }
    const lifted = grab && grab.card === card;
    if (event.key === ' ' || event.key === 'Enter') {
        event.preventDefault();
        if (lifted) {
            release(card, true);
        } else if (!grab) {
            lift(card);
        }
    } else if (lifted && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
        event.preventDefault();
        carry(card, event.key === 'ArrowLeft' ? -1 : 1);
    } else if (lifted && event.key === 'Escape') {
        event.preventDefault();
        release(card, false);
    }
});

// Leaving a lifted card with the focus puts it back
document.addEventListener('focusout', (event) => {
    if (grab && event.target === grab.card && !grab.card.contains(event.relatedTarget)) {
        const card = grab.card;
        // Moving the card in the page blurs it for a moment: wait for the focus
        window.requestAnimationFrame(() => {
            if (grab && grab.card === card && document.activeElement !== card) {
                release(card, false);
            }
        });
    }
});

// The cards take the mouse and the focus, and say how they move
function setup(root) {
    root.querySelectorAll(`${BOARD} ${COLUMN} ${CARD}`).forEach((card) => {
        if (card.dataset.kanbanReady !== undefined) {
            return;
        }
        card.dataset.kanbanReady = '';
        card.draggable = true;
        if (!card.hasAttribute('tabindex')) {
            card.tabIndex = 0;
        }
        card.setAttribute('aria-roledescription', 'movable card');
        card.setAttribute('aria-keyshortcuts', 'Space');
    });
    root.querySelectorAll(`${BOARD} ${COLUMN}`).forEach(refresh);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => setup(document));
} else {
    setup(document);
}
