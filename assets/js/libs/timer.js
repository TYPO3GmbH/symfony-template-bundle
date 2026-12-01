/**
 * Counts a .timer down to its data-timer-end (a date in ISO 8601) and
 * writes the time left into its .timer-time: "1:05:09", "04:59". It sets
 * .is-ending in the last data-timer-warning seconds (300) and .is-expired
 * at the end, where it shows data-timer-expired ("Time is up"). A timer in a
 * .timer-anchor floats at the top of the window (.is-floating) while the
 * anchor is out of sight. Each change sends the event "timer:change" with
 * the seconds left, for example to show a warning elsewhere on the page.
 */
(function () {
    'use strict';

    function format(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const rest = seconds % 60;
        const pad = (value) => String(value).padStart(2, '0');

        return (hours > 0 ? hours + ':' + pad(minutes) : pad(minutes)) + ':' + pad(rest);
    }

    function start(timer) {
        const end = Date.parse(timer.dataset.timerEnd);
        const output = timer.querySelector('.timer-time');
        if (Number.isNaN(end) || !output) {
            return;
        }
        const warning = parseInt(timer.dataset.timerWarning || '300', 10);
        const expired = timer.dataset.timerExpired || 'Time is up';

        function tick() {
            const left = Math.max(0, Math.round((end - Date.now()) / 1000));
            output.textContent = left > 0 ? format(left) : expired;
            timer.classList.toggle('is-ending', left > 0 && left <= warning);
            timer.classList.toggle('is-expired', left === 0);
            timer.dispatchEvent(new CustomEvent('timer:change', {bubbles: true, detail: {seconds: left}}));
            if (left === 0) {
                window.clearInterval(interval);
            }
        }
        const interval = window.setInterval(tick, 1000);
        tick();

        const anchor = timer.closest('.timer-anchor');
        if (anchor && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                timer.classList.toggle('is-floating', !entries[0].isIntersecting);
            }).observe(anchor);
        }
    }

    function init() {
        document.querySelectorAll('.timer[data-timer-end]').forEach(start);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
