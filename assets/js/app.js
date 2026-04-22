/**
 * Zambezi Diamond Group Portal – Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    loadCompanies();
    initScrollAnimations();
    initContactForm();
});

/* ---------- Navbar ---------- */
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const toggle = document.querySelector('.nav-toggle');
    const links  = document.querySelector('.nav-links');

    // Scroll effect
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 20);
    });

    // Mobile toggle
    if (toggle && links) {
        toggle.addEventListener('click', () => {
            links.classList.toggle('open');
            toggle.classList.toggle('active');
        });

        // Close on link click
        links.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                links.classList.remove('open');
                toggle.classList.remove('active');
            });
        });
    }

    // Active link highlight on scroll
    const sections = document.querySelectorAll('section[id]');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const top = section.offsetTop - 100;
            if (window.scrollY >= top) {
                current = section.getAttribute('id');
            }
        });
        document.querySelectorAll('.nav-links a').forEach(a => {
            a.classList.remove('active');
            if (a.getAttribute('href') === '#' + current) {
                a.classList.add('active');
            }
        });
    });
}

/* ---------- Load Companies from API ---------- */
async function loadCompanies() {
    const grid = document.getElementById('companiesGrid');
    if (!grid) return;

    try {
        const res  = await fetch('api/companies.php');
        const json = await res.json();

        if (json.success && json.data.length) {
            renderCompanies(grid, json.data);
        } else {
            renderFallbackCompanies(grid);
        }
    } catch (err) {
        console.warn('API unavailable, using fallback data:', err.message);
        renderFallbackCompanies(grid);
    }
}

function renderCompanies(grid, companies) {
    const iconLabels = ['ZDG', 'ZD', 'ZDC', 'IBS', 'BR'];
    grid.innerHTML = '';

    companies.forEach((company, index) => {
        const card = document.createElement('div');
        card.className = 'company-card fade-up';
        card.style.transitionDelay = `${index * 0.1}s`;
        card.innerHTML = `
            <div class="card-icon">${iconLabels[index] || company.name.charAt(0)}</div>
            <h3>${escapeHtml(company.name)}</h3>
            <p class="tagline">${escapeHtml(company.tagline || '')}</p>
            <p class="desc">${escapeHtml(company.description || '')}</p>
            <a href="${escapeHtml(company.website || '#')}" class="card-link">
                Learn More <span class="arrow">&rarr;</span>
            </a>
        `;
        grid.appendChild(card);
    });

    // Re-trigger scroll animations for new elements
    initScrollAnimations();
}

function renderFallbackCompanies(grid) {
    const fallback = [
        { name: 'Zambezi Diamond Group', icon: 'ZDG', tagline: 'Leading Zambia Forward',        description: 'Zambezi Diamond Group (ZDG) is the parent conglomerate uniting a portfolio of dynamic companies across construction, technology, sustainable investment, and business services — driving Zambia\'s growth.' },
        { name: 'ZD Limited',       icon: 'ZD',  tagline: 'Excellence in Every Venture',     description: 'ZD Limited is a flagship company under the Zambezi Diamond Group, delivering quality services and innovative solutions across multiple sectors.' },
        { name: 'ZDC Limited',      icon: 'ZDC', tagline: 'Building Tomorrow Today',         description: 'ZDC Limited specialises in construction, infrastructure development, and engineering solutions that drive Zambia\'s growth and modernisation.' },
        { name: 'IBS Limited',      icon: 'IBS', tagline: 'Intelligent Business Solutions',   description: 'IBS Limited provides cutting-edge technology, consulting, and business process solutions to enterprises seeking digital transformation.' },
        { name: 'Blu Reef Limited', icon: 'BR',  tagline: 'Sustainable Futures',              description: 'Blu Reef Limited focuses on sustainable investments, environmental services, and resource management for a greener Zambia.' }
    ];

    grid.innerHTML = '';
    fallback.forEach((c, i) => {
        const card = document.createElement('div');
        card.className = 'company-card fade-up';
        card.style.transitionDelay = `${i * 0.1}s`;
        card.innerHTML = `
            <div class="card-icon">${c.icon}</div>
            <h3>${c.name}</h3>
            <p class="tagline">${c.tagline}</p>
            <p class="desc">${c.description}</p>
            <a href="#" class="card-link">
                Learn More <span class="arrow">&rarr;</span>
            </a>
        `;
        grid.appendChild(card);
    });

    initScrollAnimations();
}

/* ---------- Scroll Animations ---------- */
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.fade-up').forEach(el => {
        if (!el.classList.contains('visible')) {
            observer.observe(el);
        }
    });
}

/* ---------- Contact Form ---------- */
function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const msgEl = document.getElementById('formMessage');
        const originalText = btn.textContent;

        btn.textContent = 'Sending...';
        btn.disabled = true;

        const data = new FormData(form);

        try {
            const res  = await fetch('api/contact.php', {
                method: 'POST',
                body: data
            });
            const json = await res.json();

            if (json.success) {
                showFormMessage(msgEl, 'success', 'Thank you! Your message has been sent successfully.');
                form.reset();
            } else {
                showFormMessage(msgEl, 'error', json.message || 'Something went wrong. Please try again.');
            }
        } catch (err) {
            showFormMessage(msgEl, 'error', 'Unable to send message. Please try again later.');
        }

        btn.textContent = originalText;
        btn.disabled = false;
    });
}

function showFormMessage(el, type, msg) {
    if (!el) return;
    el.className = 'form-message ' + type;
    el.textContent = msg;
    el.style.display = 'block';
    setTimeout(() => { el.style.display = 'none'; }, 6000);
}

/* ---------- Helpers ---------- */
function escapeHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}
