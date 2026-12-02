/**
 * Marks the link of the section in view in a nav.toc[data-toc-spy] with
 * aria-current="true": the last section whose top has passed the upper
 * edge of the window, the first one before that, and the last one once
 * the page is scrolled to its end. The sections are the elements the
 * links of the .toc-link point to by their hash. A click on a link marks
 * it and keeps it marked until the user scrolls on, as a short section
 * near the end of the page never reaches the top. Each change sends the
 * event "toc:change" on the nav with the id of the section.
 */
(function () {
    'use strict';

    function start(nav) {
        const entries = [];
        nav.querySelectorAll('a.toc-link[href*="#"]').forEach((link) => {
            const id = decodeURIComponent(link.hash.slice(1));
            const section = id ? document.getElementById(id) : null;
            if (section) {
                entries.push({ link: link, section: section, id: id });
            }
        });
        if (entries.length === 0) {
            return;
        }
        let current = null;
        let waiting = false;
        let pinned = false;

        function mark(entry) {
            if (entry === current) {
                return;
            }
            current = entry;
            entries.forEach((other) => {
                if (other === entry) {
                    other.link.setAttribute('aria-current', 'true');
                } else {
                    other.link.removeAttribute('aria-current');
                }
            });
            nav.dispatchEvent(new CustomEvent('toc:change', { bubbles: true, detail: { id: entry.id } }));
        }

        function update() {
            waiting = false;
            if (pinned) {
                return;
            }
            const page = document.documentElement;
            let found = entries[0];
            if (window.innerHeight + window.scrollY >= page.scrollHeight - 2) {
                // At the end of the page the last section may never reach the top
                found = entries[entries.length - 1];
            } else {
                entries.forEach((entry) => {
                    // A section counts from where a link scrolls to it
                    const margin = parseFloat(window.getComputedStyle(entry.section).scrollMarginTop) || 0;
                    if (entry.section.getBoundingClientRect().top <= margin + 1) {
                        found = entry;
                    }
                });
            }
            mark(found);
        }

        function schedule() {
            if (!waiting) {
                waiting = true;
                window.requestAnimationFrame(update);
            }
        }

        function release() {
            pinned = false;
        }

        entries.forEach((entry) => {
            entry.link.addEventListener('click', () => {
                pinned = true;
                mark(entry);
            });
        });
        ['wheel', 'touchmove', 'keydown'].forEach((type) => {
            window.addEventListener(type, release, { passive: true });
        });
        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule);
        update();
    }

    function init() {
        document.querySelectorAll('.toc[data-toc-spy]').forEach(start);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
