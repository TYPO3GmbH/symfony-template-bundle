/**
 * A small calendar to pick a day or a window of days, see css/modules/_daypicker.scss.
 *
 * <div class="daypicker" data-daypicker data-name="filters[created]" data-from="2026-11-10"
 *      data-to="2026-11-18" data-max="2026-12-01"></div>
 *
 * Attributes: data-from and data-to (YYYY-MM-DD, empty for an end left open), data-min and data-max (the first
 * and the last day to pick), data-name (adds the hidden fields "<name>[from]" and "<name>[to]").
 *
 * A day clicked sets the active end of the window, after the first day the last one is active. Arrow keys move
 * through the days, Page up and Page down through the months. The title opens the months, the year there the
 * years. The window is passed on when the reader clicks "Show": the event "daypicker:submit" (bubbles,
 * cancelable, detail {from, to}), then the form around the picker is sent, if the event is not canceled.
 */
(function () {
    'use strict';

    const WEEKDAYS = ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'];
    const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const MONTH_NAME = new Intl.DateTimeFormat('en-US', {month: 'long', year: 'numeric'});
    const SHORT_DAY = new Intl.DateTimeFormat('en-US', {month: 'short', day: 'numeric', year: 'numeric'});
    const FULL_DAY = new Intl.DateTimeFormat('en-US', {weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'});

    function pad(number) {
        return String(number).padStart(2, '0');
    }

    function keyOf(date) {
        return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
    }

    function dateOf(key) {
        const parts = key.split('-').map(Number);
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function validKey(value) {
        return /^\d{4}-\d{2}-\d{2}$/.test(value || '') ? value : '';
    }

    // The icons of @typo3/icons: actions-close and the chevrons
    const ICONS = {
        close: 'M11.9 5.5 9.4 8l2.5 2.5c.2.2.2.5 0 .7l-.7.7c-.2.2-.5.2-.7 0L8 9.4l-2.5 2.5c-.2.2-.5.2-.7 0l-.7-.7c-.2-.2-.2-.5 0-.7L6.6 8 4.1 5.5c-.2-.2-.2-.5 0-.7l.7-.7c.2-.2.5-.2.7 0L8 6.6l2.5-2.5c.2-.2.5-.2.7 0l.7.7c.2.2.2.5 0 .7',
        'chevron-start': 'M6.414 8 9.95 4.464l-.707-.707L5 8l4.243 4.243.707-.707z',
        'chevron-end': 'M9.586 8 6.05 11.536l.707.707L11 8 6.757 3.757l-.707.707z',
        'chevron-down': 'm4.464 6.05-.707.707L8 11l4.243-4.243-.707-.707L8 9.586z'
    };

    function icon(name) {
        return '<svg class="daypicker-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">' +
            '<path fill="currentColor" d="' + ICONS[name] + '"/></svg>';
    }

    function init(root) {
        const today = keyOf(new Date());
        const max = validKey(root.dataset.max);
        const min = validKey(root.dataset.min) || (new Date().getFullYear() - 25) + '-01-01';
        const name = root.dataset.name || '';
        const state = {
            first: validKey(root.dataset.from),
            last: validKey(root.dataset.to),
            end: 'first',
            view: 'days',
            hover: null,
            month: null,
            cursor: ''
        };
        let focusCursor = false;
        const fields = {};

        if (name !== '') {
            ['from', 'to'].forEach(function (end) {
                const field = document.createElement('input');
                field.type = 'hidden';
                field.name = name + '[' + end + ']';
                root.before(field);
                fields[end] = field;
            });
        }

        function stepper() {
            return max !== '' ? max : today;
        }

        function show(key) {
            const day = dateOf(key);
            state.month = new Date(day.getFullYear(), day.getMonth(), 1);
            state.cursor = key;
        }

        function following(months) {
            return new Date(state.month.getFullYear(), state.month.getMonth() + months, 1);
        }

        // The window with a day as its active end: a first day after the last one, or a last day before the first
        // one, is both ends
        function withDay(key) {
            if (state.end === 'first') {
                return [key, state.last !== '' && key > state.last ? key : state.last];
            }
            return [state.first !== '' && key < state.first ? key : state.first, key];
        }

        function shown() {
            return state.hover === null ? [state.first, state.last] : withDay(state.hover);
        }

        function syncFields() {
            if (fields.from) {
                fields.from.value = state.first;
                fields.to.value = state.last;
            }
        }

        function endField(end, label, key, open) {
            const active = state.end === end;
            const clear = key === '' ? '' :
                '<button type="button" class="daypicker-clear" data-clear="' + end + '" title="Empty: ' +
                open.toLowerCase() + '" aria-label="Empty ' + label.toLowerCase() + '">' + icon('close') + '</button>';
            return '<div class="daypicker-end' + (active ? ' is-active' : '') + '" data-end="' + end + '">' +
                '<button type="button" class="daypicker-end-button" data-end-button="' + end + '" aria-pressed="' + active + '">' +
                '<span>' + label + '</span>' +
                (key === '' ? '<em>' + open + '</em>' : SHORT_DAY.format(dateOf(key))) +
                '</button>' + clear + '</div>';
        }

        function dayClasses(date, from, to) {
            const key = keyOf(date);
            const between = (from !== '' || to !== '') && key > from && (to === '' || key < to);
            return ['daypicker-day',
                date.getMonth() === state.month.getMonth() ? '' : 'is-outside',
                key === from || key === to ? 'is-end' : '',
                // The band of the days between runs up to the middle of an end
                key === from && key !== to ? 'is-from' : '',
                key === to && key !== from ? 'is-to' : '',
                between ? 'is-between' : '',
                key === today ? 'is-today' : ''
            ].filter(Boolean).join(' ');
        }

        function daysHtml() {
            const start = new Date(state.month.getFullYear(), state.month.getMonth(), 1);
            // Back to the Monday of the week the month starts in
            start.setDate(1 - ((start.getDay() + 6) % 7));
            const range = shown();
            let html = '<div class="daypicker-grid" role="group" aria-label="Days of ' + MONTH_NAME.format(state.month) + '">';
            WEEKDAYS.forEach(function (day) {
                html += '<span class="daypicker-weekday" aria-hidden="true">' + day + '</span>';
            });
            // Six weeks, whatever the month: the calendar keeps its height
            for (let index = 0; index < 42; index++) {
                const date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + index);
                const key = keyOf(date);
                const pressed = key === range[0] || key === range[1];
                html += '<button type="button" class="' + dayClasses(date, range[0], range[1]) + '" data-day="' + key + '"' +
                    ' tabindex="' + (key === state.cursor ? 0 : -1) + '" aria-label="' + FULL_DAY.format(date) + '"' +
                    ' aria-pressed="' + pressed + '"' +
                    (key < min || (max !== '' && key > max) ? ' disabled' : '') + '>' + date.getDate() + '</button>';
            }
            return html + '</div>';
        }

        function monthsHtml() {
            const year = state.month.getFullYear();
            let html = '<div class="daypicker-choices" role="group" aria-label="Months of ' + year + '">';
            MONTHS.forEach(function (label, month) {
                const disabled = max !== '' && keyOf(new Date(year, month, 1)) > max;
                html += '<button type="button" data-month="' + month + '"' +
                    (month === state.month.getMonth() ? ' class="is-shown"' : '') +
                    (disabled ? ' disabled' : '') + '>' + label + '</button>';
            });
            return html + '</div>';
        }

        function yearsHtml() {
            const last = Number(stepper().slice(0, 4));
            const first = Number(min.slice(0, 4));
            let html = '<div class="daypicker-choices is-years" role="group" aria-label="Years">';
            for (let year = last; year >= first; year--) {
                html += '<button type="button" data-year="' + year + '"' +
                    (year === state.month.getFullYear() ? ' class="is-shown"' : '') + '>' + year + '</button>';
            }
            return html + '</div>';
        }

        function render() {
            const days = state.view === 'days';
            const year = state.month.getFullYear();
            const step = days ? 1 : 12;
            const title = days ? MONTH_NAME.format(state.month) : String(year);
            const atStart = days ? keyOf(state.month) <= min : year <= Number(min.slice(0, 4));
            const atEnd = days ? keyOf(following(1)) > stepper() : year >= Number(stepper().slice(0, 4));
            const years = state.view === 'years';
            root.innerHTML =
                '<div class="daypicker-ends" role="group" aria-label="The day the calendar sets">' +
                    endField('first', 'From', state.first, 'The first day') +
                    endField('last', 'To', state.last, 'Now') +
                '</div>' +
                '<div class="daypicker-head">' +
                    '<button type="button" class="daypicker-turn" data-turn="' + -step + '" title="' +
                        (days ? 'The month before' : 'The year before') + '"' + (years || atStart ? ' disabled' : '') + '>' + icon('chevron-start') + '</button>' +
                    '<button type="button" class="daypicker-title" data-title title="' + (days ? 'Pick a month' : 'Pick a year') + '"' +
                        (years ? ' disabled' : '') + ' aria-live="polite">' +
                        (years ? 'Pick a year' : title + ' ' + icon('chevron-down')) + '</button>' +
                    '<button type="button" class="daypicker-turn" data-turn="' + step + '" title="' +
                        (days ? 'The next month' : 'The next year') + '"' + (years || atEnd ? ' disabled' : '') + '>' + icon('chevron-end') + '</button>' +
                '</div>' +
                (days ? daysHtml() : state.view === 'months' ? monthsHtml() : yearsHtml()) +
                '<div class="daypicker-foot">' +
                    '<button type="button" class="daypicker-quick" data-today>Today</button>' +
                    '<button type="button" class="daypicker-quick" data-all title="From the first to the last day of ' + title + '"' +
                        (years ? ' disabled' : '') + '>' + (days ? 'Whole month' : 'Whole year') + '</button>' +
                    '<button type="button" class="daypicker-submit" data-submit>Show</button>' +
                '</div>';
            syncFields();
            if (focusCursor) {
                focusCursor = false;
                const target = root.querySelector('[data-day="' + state.cursor + '"]');
                if (target) {
                    target.focus();
                }
            }
        }

        // The window under the pointer, without a new markup: the day under the pointer stays where it is
        function paint() {
            const range = shown();
            root.querySelectorAll('[data-day]').forEach(function (button) {
                const date = dateOf(button.dataset.day);
                button.className = dayClasses(date, range[0], range[1]);
                button.setAttribute('aria-pressed', String(button.dataset.day === range[0] || button.dataset.day === range[1]));
            });
        }

        function pick(key) {
            const range = withDay(key);
            state.first = range[0];
            state.last = range[1];
            show(key);
            state.view = 'days';
            state.hover = null;
            // After the first day comes the last one
            state.end = 'last';
            render();
        }

        function pickAll() {
            const year = state.month.getFullYear();
            const range = state.view === 'days'
                ? [state.month, new Date(year, state.month.getMonth() + 1, 0)]
                : [new Date(year, 0, 1), new Date(year, 11, 31)];
            const last = keyOf(range[1]);
            state.first = keyOf(range[0]);
            state.last = max !== '' && last > max ? max : last;
            state.end = 'last';
            state.hover = null;
            render();
        }

        function submit() {
            const detail = {from: state.first, to: state.last};
            const event = new CustomEvent('daypicker:submit', {detail: detail, bubbles: true, cancelable: true});
            if (root.dispatchEvent(event) && root.closest('form')) {
                root.closest('form').requestSubmit();
            }
        }

        root.addEventListener('click', function (event) {
            const target = event.target instanceof Element ? event.target.closest('button') : null;
            if (!target || !root.contains(target)) {
                return;
            }
            // Not the button of a form around the picker
            event.preventDefault();
            if (target.dataset.day) {
                pick(target.dataset.day);
            } else if (target.dataset.clear) {
                state[target.dataset.clear] = '';
                state.end = target.dataset.clear;
                state.hover = null;
                render();
            } else if (target.dataset.endButton) {
                state.end = target.dataset.endButton;
                state.view = 'days';
                show((target.dataset.endButton === 'first' ? state.first : state.last) || state.first || state.last || stepper());
                render();
            } else if (target.dataset.turn) {
                state.month = following(Number(target.dataset.turn));
                state.cursor = keyOf(state.month);
                render();
            } else if (target.hasAttribute('data-title')) {
                state.view = state.view === 'days' ? 'months' : 'years';
                render();
            } else if (target.dataset.month) {
                state.month = new Date(state.month.getFullYear(), Number(target.dataset.month), 1);
                state.cursor = keyOf(state.month);
                state.view = 'days';
                render();
            } else if (target.dataset.year) {
                state.month = new Date(Number(target.dataset.year), state.month.getMonth(), 1);
                state.cursor = keyOf(state.month);
                state.view = 'months';
                render();
            } else if (target.hasAttribute('data-today')) {
                pick(stepper());
            } else if (target.hasAttribute('data-all')) {
                pickAll();
            } else if (target.hasAttribute('data-submit')) {
                submit();
            }
        });

        root.addEventListener('pointerover', function (event) {
            const target = event.target instanceof Element ? event.target.closest('[data-day]') : null;
            if (target && !target.disabled && state.hover !== target.dataset.day) {
                state.hover = target.dataset.day;
                paint();
            }
        });
        root.addEventListener('pointerleave', function () {
            if (state.hover !== null) {
                state.hover = null;
                paint();
            }
        });

        root.addEventListener('keydown', function (event) {
            const steps = {ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7};
            const months = {PageUp: -1, PageDown: 1};
            if (state.view !== 'days' || (!(event.key in steps) && !(event.key in months))) {
                return;
            }
            event.preventDefault();
            const from = dateOf(state.cursor);
            const next = keyOf(new Date(from.getFullYear(), from.getMonth() + (months[event.key] || 0), from.getDate() + (steps[event.key] || 0)));
            if (next < min || (max !== '' && next > max)) {
                return;
            }
            show(next);
            state.hover = state.cursor;
            focusCursor = true;
            render();
        });

        show(state.first || state.last || stepper());
        render();
    }

    function initAll() {
        document.querySelectorAll('[data-daypicker]').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
}());
