(function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const disableMotion = reduceMotion || window.matchMedia('(max-width: 767px)').matches;
    const lead = document.getElementById('lead');
    const problemField = document.getElementById('problem');
    const phoneField = document.getElementById('phone');
    const stickyQuery = window.matchMedia('(max-width: 767px)');
    const staticForm = document.querySelector('[data-static-form]');

    function scrollToLead() {
        if (!lead) {
            return;
        }
        lead.scrollIntoView({ behavior: disableMotion ? 'auto' : 'smooth', block: 'start' });
    }

    document.querySelectorAll('[data-scroll]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');
            if (!href || !href.startsWith('#')) {
                return;
            }

            const target = document.querySelector(href);
            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: disableMotion ? 'auto' : 'smooth', block: 'start' });
        });
    });

    document.querySelectorAll('[data-problem]').forEach((button) => {
        button.addEventListener('click', () => {
            if (problemField) {
                problemField.value = button.getAttribute('data-problem') || '';
                problemField.dispatchEvent(new Event('input', { bubbles: true }));
            }
            scrollToLead();
            window.setTimeout(() => {
                if (problemField) {
                    problemField.focus({ preventScroll: true });
                }
            }, disableMotion ? 0 : 320);
        });
    });

    if (phoneField) {
        phoneField.addEventListener('input', () => {
            phoneField.value = phoneField.value.replace(/[^\d\s()+-]/g, '');
        });
    }

    if (staticForm) {
        staticForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const note = staticForm.querySelector('.form-note');
            if (note) {
                note.textContent = 'GitHub Pages не сохраняет PHP-заявки. Сейчас откроется звонок в сервис, чтобы мастер сразу уточнил заезд и цену.';
            }

            window.setTimeout(() => {
                window.location.href = 'tel:+79169685231';
            }, 250);
        });
    }

    function updateStickyState() {
        if (!stickyQuery.matches) {
            document.body.classList.remove('sticky-ready');
            return;
        }

        document.body.classList.toggle('sticky-ready', window.scrollY > 520);
    }

    updateStickyState();
    window.addEventListener('scroll', updateStickyState, { passive: true });
    stickyQuery.addEventListener('change', updateStickyState);
})();
