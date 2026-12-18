/* Native anchors still work if JS is unavailable. No third-party library needed. */
(function () {
    'use strict';

    function init() {
        const page = document.querySelector('.mb-article-page');
        if (!page) return;

        const prose = page.querySelector('.mb-prose');
        if (!prose) return;

        const links = Array.from(page.querySelectorAll('.mb-toc a[href^="#"]'));
        if (!links.length) return;

        const headings = Array.from(prose.querySelectorAll('h2[id], h3[id], h4[id], h5[id]'));
        if (!headings.length) return;

        const byId = new Map(headings.map(heading => [heading.id, heading]));
        const headerCandidates = Array.from(document.querySelectorAll('header, header nav'));
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let offset = 16;
        let frame = 0;
        let currentId = null;

        function measureOffset() {
            let bottom = 0;
            for (const header of headerCandidates) {
                const style = window.getComputedStyle(header);
                if (style.position !== 'fixed' && style.position !== 'sticky') continue;
                const rect = header.getBoundingClientRect();
                // Ignore invisible or side-oriented elements and large menu overlays.
                if (rect.height <= 0 || rect.bottom <= 0 || rect.top > 24
                    || rect.width < window.innerWidth * 0.5 || rect.bottom >= window.innerHeight * 0.5) continue;
                bottom = Math.max(bottom, rect.bottom);
            }
            const next = Math.ceil(bottom + 16);
            if (next !== offset || !page.style.getPropertyValue('--mb-toc-offset')) {
                offset = next;
                page.style.setProperty('--mb-toc-offset', offset + 'px');
            }
        }

        function setCurrent(id) {
            if (currentId === id) return;
            currentId = id;
            for (const link of links) {
                const active = link.getAttribute('href') === '#' + id;
                link.classList.toggle('is-current', active);
                if (active) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            }
        }

        function updateCurrent() {
            measureOffset();
            let current = null;
            const threshold = offset + 36;
            for (const heading of headings) {
                if (heading.getBoundingClientRect().top <= threshold) current = heading.id;
                else break;
            }
            setCurrent(current);
        }

        function scheduleUpdate() {
            if (frame) return;
            frame = window.requestAnimationFrame(function () {
                frame = 0;
                updateCurrent();
            });
        }

        page.addEventListener('click', function (event) {
            if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey
                || event.shiftKey || event.altKey) return;
            const link = event.target.closest && event.target.closest('.mb-toc a[href^="#"]');
            if (!link || !page.contains(link)) return;

            const id = link.getAttribute('href').slice(1);
            const heading = byId.get(id);
            if (!heading) return;
            event.preventDefault();

            const mobile = link.closest('.mb-mobile-toc');
            if (mobile && mobile.open) mobile.open = false;

            // Wait for the mobile details panel to collapse before measuring.
            window.requestAnimationFrame(function () {
                measureOffset();
                setCurrent(id);
                if (!heading.hasAttribute('tabindex')) heading.setAttribute('tabindex', '-1');
                heading.focus({ preventScroll: true });
                const top = Math.max(0, Math.round(window.scrollY + heading.getBoundingClientRect().top - offset - 12));
                const hash = '#' + encodeURIComponent(id);
                if (window.location.hash !== hash) {
                    try { window.history.pushState(null, '', hash); }
                    catch (_) { /* Scrolling remains usable in restricted contexts. */ }
                }
                window.scrollTo({ top, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
            });
        });

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate, { passive: true });
        window.addEventListener('load', scheduleUpdate);
        window.addEventListener('hashchange', scheduleUpdate);
        updateCurrent();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
    else init();
})();
