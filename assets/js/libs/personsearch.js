/**
 * An input that finds people and lists them below it, see css/modules/_person-search.scss.
 *
 * <div class="person-search" data-person-search data-url="/people" data-filter="author"> ... </div>
 *
 * Where the people come from:
 *   data-url     an endpoint that answers GET <url>?term=<typed> with a JSON list
 *   data-people  or a static list in the attribute, filtered in the browser
 * A person is {name, key (optional, the name is the default), count (optional), avatar (optional URL)}.
 * Other attributes: data-param (the query parameter, "term" by default), data-min-length (2 by default),
 * data-filter (adds a hidden field "filters[<filter>][<key>]" for the person picked) and data-submit (sends the
 * form around the input after a pick).
 *
 * Arrow keys move through the suggestions, Enter picks one, Escape closes them. A pick fills the input with
 * the name and fires "personsearch:pick" (bubbles, detail is the person).
 */
(function () {
    'use strict';

    const DELAY = 200;

    // The name with the typed part marked, built from text nodes only
    function highlighted(name, term) {
        const fragment = document.createDocumentFragment();
        const start = name.toLowerCase().indexOf(term.toLowerCase());
        if (start < 0) {
            fragment.append(name);
            return fragment;
        }
        const mark = document.createElement('mark');
        mark.textContent = name.slice(start, start + term.length);
        fragment.append(name.slice(0, start), mark, name.slice(start + term.length));
        return fragment;
    }

    function initials(name) {
        return name.split(/\s+/).filter(Boolean).slice(0, 2).map(function (part) {
            return part.charAt(0).toUpperCase();
        }).join('');
    }

    function init(container) {
        const field = container.querySelector('.person-search-input');
        const results = container.querySelector('.person-search-results');
        const message = container.querySelector('.person-search-message');
        if (!field || !results || !message) {
            return;
        }
        const idPrefix = (field.id || 'person-search') + '-option-';
        const minLength = parseInt(container.dataset.minLength || '2', 10);
        const param = container.dataset.param || 'term';
        let staticPeople = null;
        if (container.dataset.people) {
            try {
                staticPeople = JSON.parse(container.dataset.people);
            } catch (error) {
                staticPeople = [];
            }
        }
        const picked = new Set();
        let people = [];
        let active = -1;
        let loading = null;
        let timer = null;

        function keyOf(person) {
            return String(person.key !== undefined ? person.key : person.name);
        }

        function showMessage(text) {
            message.textContent = text;
            message.hidden = text === '';
        }

        function close() {
            results.hidden = true;
            results.replaceChildren();
            field.setAttribute('aria-expanded', 'false');
            field.removeAttribute('aria-activedescendant');
            active = -1;
        }

        function setActive(index) {
            const options = results.querySelectorAll('.person-search-option');
            if (options.length === 0) {
                return;
            }
            active = (index + options.length) % options.length;
            options.forEach(function (option, position) {
                const isActive = position === active;
                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-selected', isActive ? 'true' : 'false');
                if (isActive) {
                    field.setAttribute('aria-activedescendant', option.id);
                    option.scrollIntoView({block: 'nearest'});
                }
            });
        }

        function pick(person) {
            picked.add(keyOf(person));
            field.value = person.name;
            if (container.dataset.filter) {
                const form = field.form;
                const name = 'filters[' + container.dataset.filter + '][' + keyOf(person) + ']';
                if (form && !form.elements.namedItem(name)) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = name;
                    hidden.value = 'true';
                    form.appendChild(hidden);
                }
            }
            close();
            showMessage('');
            container.dispatchEvent(new CustomEvent('personsearch:pick', {bubbles: true, detail: person}));
            if (container.hasAttribute('data-submit') && field.form) {
                field.disabled = true;
                container.classList.add('is-loading');
                field.form.submit();
            }
        }

        function render(term) {
            close();
            if (people.length === 0) {
                showMessage('Nobody matches “' + term + '”.');
                return;
            }
            showMessage('');
            people.forEach(function (person, index) {
                const option = document.createElement('li');
                option.className = 'person-search-option';
                option.id = idPrefix + index;
                option.setAttribute('role', 'option');
                option.setAttribute('aria-selected', 'false');

                let avatar;
                if (person.avatar) {
                    avatar = document.createElement('img');
                    avatar.src = person.avatar;
                    avatar.alt = '';
                } else {
                    avatar = document.createElement('span');
                    avatar.textContent = initials(person.name);
                }
                avatar.className = 'person-search-avatar';

                const name = document.createElement('span');
                name.className = 'person-search-name';
                name.append(highlighted(person.name, term));

                option.append(avatar, name);
                if (person.count !== undefined) {
                    const count = document.createElement('span');
                    count.className = 'person-search-count';
                    count.textContent = String(person.count);
                    option.append(count);
                }
                if (picked.has(keyOf(person))) {
                    option.classList.add('is-selected');
                    option.title = 'Selected already';
                }
                // Before the field loses the focus
                option.addEventListener('mousedown', function (event) {
                    event.preventDefault();
                    pick(person);
                });
                option.addEventListener('mousemove', function () {
                    if (active !== index) {
                        setActive(index);
                    }
                });
                results.append(option);
            });
            results.hidden = false;
            field.setAttribute('aria-expanded', 'true');
        }

        function find(term) {
            if (staticPeople !== null) {
                const needle = term.toLowerCase();
                return Promise.resolve(staticPeople.filter(function (person) {
                    return person.name.toLowerCase().indexOf(needle) >= 0;
                }));
            }
            const url = new URL(container.dataset.url, window.location.href);
            url.searchParams.set(param, term);
            return fetch(url, {headers: {Accept: 'application/json'}}).then(function (response) {
                return response.ok ? response.json() : [];
            });
        }

        function load(term) {
            container.classList.add('is-loading');
            const request = find(term)
                .catch(function () {
                    return [];
                })
                .then(function (found) {
                    // An older request must not overwrite the answer to a newer one
                    if (loading !== request) {
                        return;
                    }
                    container.classList.remove('is-loading');
                    people = found;
                    render(term);
                });
            loading = request;
            return request;
        }

        field.addEventListener('input', function () {
            window.clearTimeout(timer);
            const term = field.value.trim();
            loading = null;
            container.classList.remove('is-loading');
            if (term.length < minLength) {
                people = [];
                close();
                showMessage('');
                return;
            }
            timer = window.setTimeout(function () {
                load(term);
            }, staticPeople !== null ? 0 : DELAY);
        });

        field.addEventListener('keydown', function (event) {
            switch (event.key) {
                case 'ArrowDown':
                case 'ArrowUp':
                    if (!results.hidden) {
                        event.preventDefault();
                        setActive(active + (event.key === 'ArrowDown' ? 1 : -1));
                    }
                    break;
                case 'Enter':
                    // Never sends the form with the search field as it is
                    event.preventDefault();
                    if (active >= 0 && people[active]) {
                        pick(people[active]);
                    } else if (people.length === 1) {
                        pick(people[0]);
                    }
                    break;
                case 'Escape':
                    if (!results.hidden) {
                        event.preventDefault();
                        close();
                    }
                    break;
            }
        });

        field.addEventListener('focus', function () {
            if (people.length > 0 && field.value.trim().length >= minLength) {
                render(field.value.trim());
            }
        });
        field.addEventListener('blur', close);
    }

    function initAll() {
        document.querySelectorAll('[data-person-search]').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
}());
