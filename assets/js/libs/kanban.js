/*
 * The heads of the columns of a board (.kanban-column-title) stick to the
 * top while their cards scroll by. A stuck head gets the class "is-stuck"
 * and with it a shadow over the cards below. CSS cannot tell in every
 * browser when sticky sticks, so this compares each head with its column
 * once a frame while the page, a box around the board or a full screen
 * element scrolls.
 */
let pending = false;

// The top of what the head sticks to: the next box that scrolls, or the screen
function stickyTop(head) {
    for (let box = head.parentElement; box && box !== document.documentElement; box = box.parentElement) {
        if (/auto|scroll/.test(window.getComputedStyle(box).overflowY)) {
            return box.getBoundingClientRect().top;
        }
    }
    return 0;
}

function update() {
    pending = false;
    document.querySelectorAll('.kanban-column-title').forEach((head) => {
        const column = head.parentElement;
        if (!column) {
            return;
        }
        // It sticks while it stands at the top of the screen or the box,
        // below the top of its column. At the end of a short column it
        // leaves with it.
        const top = head.getBoundingClientRect().top;
        const stuck = Math.abs(top - stickyTop(head)) < 1 && top - column.getBoundingClientRect().top > 1;
        head.classList.toggle('is-stuck', stuck);
    });
}

function schedule() {
    if (!pending) {
        pending = true;
        window.requestAnimationFrame(update);
    }
}

// The scroll of a full screen element does not bubble: listen while capturing
document.addEventListener('scroll', schedule, { capture: true, passive: true });
document.addEventListener('fullscreenchange', schedule);
document.addEventListener('DOMContentLoaded', schedule);
