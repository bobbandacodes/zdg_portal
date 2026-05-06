/**
 * Zambezi Diamond Group Portal – Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initLoader();
    initNavbar();
    initScrollAnimations();
    initContactForm();
    initPageExitTransitions();
});

/* ============================================================
   LOADER
   Minimum display: 2.6s (matches progress bar fill + small buffer)
   Dismisses once both the timer AND the window.load event fire.
   ============================================================ */
function initLoader() {
    const loader = document.getElementById('zdg-loader');
    if (!loader) return;

    const MIN_MS  = 2600;
    const started = Date.now();
    let   windowLoaded = false;
    let   timerDone    = false;

    function tryDismiss() {
        if (!windowLoaded || !timerDone) return;

        loader.classList.add('loader-out');
        document.body.classList.add('page-ready');

        // Re-run scroll observer so in-viewport cards animate in
        setTimeout(initScrollAnimations, 100);

        loader.addEventListener('transitionend', () => loader.remove(), { once: true });
    }

    // Honour the minimum display time
    const elapsed   = Date.now() - started;
    const remaining = Math.max(0, MIN_MS - elapsed);
    setTimeout(() => { timerDone = true; tryDismiss(); }, remaining);

    // Also wait for all assets (images) to finish loading
    if (document.readyState === 'complete') {
        windowLoaded = true;
        tryDismiss();
    } else {
        window.addEventListener('load', () => { windowLoaded = true; tryDismiss(); }, { once: true });
    }
}

/* ============================================================
   NAVBAR
   ============================================================ */
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const toggle = document.querySelector('.nav-toggle');
    const links  = document.querySelector('.nav-links');

    if (!navbar) return;

    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });

    if (toggle && links) {
        toggle.addEventListener('click', () => {
            links.classList.toggle('open');
            toggle.classList.toggle('active');
        });

        links.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                links.classList.remove('open');
                toggle.classList.remove('active');
            });
        });
    }

    // Active link on scroll
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(s => {
            if (window.scrollY >= s.offsetTop - 120) current = s.id;
        });
        document.querySelectorAll('.nav-links a').forEach(a => {
            a.classList.toggle('active', a.getAttribute('href') === '#' + current);
        });
    }, { passive: true });
}

/* ============================================================
   SCROLL ANIMATIONS (IntersectionObserver)
   ============================================================ */
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up:not(.visible)').forEach(el => observer.observe(el));
}

/* ============================================================
   PAGE EXIT TRANSITIONS
   Fade out on internal navigation (not anchors / mailto / tel)
   ============================================================ */
function initPageExitTransitions() {
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href]');
        if (!a) return;

        const href = a.getAttribute('href');
        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            href.startsWith('javascript:') ||
            a.target === '_blank' ||
            e.metaKey || e.ctrlKey || e.shiftKey
        ) return;

        e.preventDefault();
        document.body.classList.add('page-exit');
        setTimeout(() => { window.location.href = href; }, 260);
    });
}

/* ============================================================
   CONTACT FORM
   ============================================================ */
function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', async e => {
        e.preventDefault();
        const btn  = form.querySelector('button[type="submit"]');
        const msgEl = document.getElementById('formMessage');
        const orig  = btn.textContent;

        btn.textContent = 'Sending…';
        btn.disabled    = true;

        try {
            const res  = await fetch('api/contact.php', { method: 'POST', body: new FormData(form) });
            const json = await res.json();

            if (json.success) {
                showFormMessage(msgEl, 'success', 'Thank you! Your message has been sent successfully.');
                form.reset();
            } else {
                showFormMessage(msgEl, 'error', json.message || 'Something went wrong. Please try again.');
            }
        } catch {
            showFormMessage(msgEl, 'error', 'Unable to send message. Please try again later.');
        }

        btn.textContent = orig;
        btn.disabled    = false;
    });
}

function showFormMessage(el, type, msg) {
    if (!el) return;
    el.className    = 'form-message ' + type;
    el.textContent  = msg;
    el.style.display = 'block';
    setTimeout(() => { el.style.display = 'none'; }, 6000);
}

/* ============================================================
   HELPERS
   ============================================================ */
function escapeHtml(str) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(str));
    return d.innerHTML;
}
