/**
 * ModernDynamic - Main JavaScript
 * Dark mode, Scroll effects, Search, Animations, AJAX
 */

'use strict';

// ============================================
// DOM READY
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initDarkMode();
    initSearch();
    initBackToTop();
    initAOS();
    initSkillBars();
    initCounters();
    initLazyImages();
    initFormValidation();
    initNewsletter();
    initPageLoader();
    setActiveNav();
});

// ============================================
// PAGE LOADER
// ============================================
function initPageLoader() {
    const loader = document.querySelector('.page-loader');
    if (loader) {
        window.addEventListener('load', () => {
            setTimeout(() => { loader.classList.add('hidden'); }, 300);
        });
    }
}

// ============================================
// NAVBAR SCROLL EFFECT
// ============================================
function initNavbar() {
    const navbar = document.getElementById('mainNavbar');
    if (!navbar) return;
    const onScroll = () => {
        navbar.classList.toggle('scrolled', window.scrollY > 80);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// ============================================
// DARK MODE TOGGLE
// ============================================
function initDarkMode() {
    const toggle = document.getElementById('darkModeToggle');
    const html = document.documentElement;
    const isDark = () => html.getAttribute('data-theme') === 'dark';

    if (!toggle) return;

    toggle.addEventListener('click', () => {
        const dark = !isDark();
        html.setAttribute('data-theme', dark ? 'dark' : 'light');
        document.cookie = `dark_mode=${dark}; path=/; max-age=${60 * 60 * 24 * 365}`;
        toggle.querySelector('i').className = `fas fa-${dark ? 'sun' : 'moon'}`;
        // Smooth transition
        html.style.transition = 'background-color 0.3s, color 0.3s';
    });
}

// ============================================
// ACTIVE NAV LINK
// ============================================
function setActiveNav() {
    const links = document.querySelectorAll('#mainNavbar .nav-link');
    const path = window.location.pathname;
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (href && (path === href || path.endsWith(href.split('/').pop()))) {
            link.classList.add('active');
        }
    });
}

// ============================================
// SEARCH OVERLAY
// ============================================
function initSearch() {
    const toggle  = document.getElementById('searchToggle');
    const overlay = document.getElementById('searchOverlay');
    const closeBtn = document.getElementById('searchClose');
    const input   = document.getElementById('searchInput');
    const results = document.getElementById('searchResults');
    if (!toggle || !overlay) return;

    const open = () => { overlay.classList.add('active'); setTimeout(() => input?.focus(), 100); };
    const close = () => { overlay.classList.remove('active'); if (results) results.innerHTML = ''; };

    toggle.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    overlay.addEventListener('click', e => { if (e.target === overlay) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });

    // AJAX Search
    let searchTimer;
    input?.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = input.value.trim();
        if (q.length < 2) { results.innerHTML = ''; return; }
        searchTimer = setTimeout(() => performSearch(q, results), 300);
    });
}

async function performSearch(q, resultsEl) {
    try {
        const res = await fetch(`/ModernDynamicFull-Stack/includes/search_handler.php?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (!data.results?.length) {
            resultsEl.innerHTML = '<div class="search-result-item"><span style="color:var(--text-muted)">No results found.</span></div>';
            return;
        }
        resultsEl.innerHTML = data.results.map(r => `
            <a href="${r.url}" class="search-result-item text-decoration-none">
                <div class="search-result-icon" style="width:40px;height:40px;background:rgba(108,99,255,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0;">
                    <i class="fas ${r.icon}"></i>
                </div>
                <div>
                    <strong style="color:var(--text-primary);font-size:0.9rem;">${r.title}</strong>
                    <span style="display:block;color:var(--text-muted);font-size:0.78rem;">${r.type}</span>
                </div>
            </a>`).join('');
    } catch (e) { console.error('Search error', e); }
}

// ============================================
// BACK TO TOP
// ============================================
function initBackToTop() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;
    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ============================================
// AOS INIT
// ============================================
function initAOS() {
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 60 });
    }
}

// ============================================
// SKILL BARS
// ============================================
function initSkillBars() {
    const bars = document.querySelectorAll('.skill-fill');
    if (!bars.length) return;
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                el.style.width = el.dataset.width || '0%';
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.3 });
    bars.forEach(bar => observer.observe(bar));
}

// ============================================
// COUNTER ANIMATION
// ============================================
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
}

function animateCounter(el) {
    const target = parseInt(el.dataset.counter);
    const suffix = el.dataset.suffix || '';
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    const update = () => {
        current = Math.min(current + step, target);
        el.textContent = Math.round(current) + suffix;
        if (current < target) requestAnimationFrame(update);
    };
    requestAnimationFrame(update);
}

// ============================================
// LAZY IMAGES
// ============================================
function initLazyImages() {
    const imgs = document.querySelectorAll('img[loading="lazy"]');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    obs.unobserve(img);
                }
            });
        });
        imgs.forEach(img => obs.observe(img));
    } else {
        imgs.forEach(img => img.classList.add('loaded'));
    }
}

// ============================================
// FORM VALIDATION
// ============================================
function initFormValidation() {
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', e => {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// ============================================
// CONTACT FORM AJAX
// ============================================
function submitContactForm(formEl) {
    const btn = formEl.querySelector('[type="submit"]');
    const data = new FormData(formEl);
    const msgEl = document.getElementById('contactMessage');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
    if (msgEl) msgEl.innerHTML = '';

    fetch('/ModernDynamicFull-Stack/includes/contact_handler.php', {
        method: 'POST', body: data
    })
    .then(r => r.json())
    .then(res => {
        if (msgEl) {
            msgEl.innerHTML = `<div class="alert alert-${res.success ? 'success' : 'error'} mt-3">
                <i class="fas fa-${res.success ? 'check-circle' : 'times-circle'} me-2"></i>${res.message}
            </div>`;
        }
        if (res.success) formEl.reset();
    })
    .catch(() => {
        if (msgEl) msgEl.innerHTML = '<div class="alert alert-error mt-3"><i class="fas fa-times-circle me-2"></i>An error occurred. Please try again.</div>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';
    });
}

// ============================================
// NEWSLETTER FORM
// ============================================
function initNewsletter() {
    const form = document.getElementById('newsletterForm');
    if (!form) return;
    form.addEventListener('submit', e => {
        e.preventDefault();
        const btn = form.querySelector('button');
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.style.background = '#43e97b';
        setTimeout(() => { btn.innerHTML = '<i class="fas fa-paper-plane"></i>'; btn.style.background = ''; }, 2500);
    });
}

// ============================================
// PASSWORD TOGGLE
// ============================================
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.querySelector(`[onclick="togglePassword('${inputId}')"] i`);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon?.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon?.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// ============================================
// ADMIN IMAGE PREVIEW
// ============================================
function previewImage(inputEl, previewId) {
    const file = inputEl.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById(previewId);
        if (preview) { preview.src = e.target.result; preview.style.display = 'block'; }
    };
    reader.readAsDataURL(file);
}

// ============================================
// CONFIRM DELETE
// ============================================
function confirmDelete(url, name = 'this item') {
    if (confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
        window.location.href = url;
    }
}

// ============================================
// DASHBOARD MOBILE SIDEBAR
// ============================================
function toggleSidebar() {
    const sidebar = document.querySelector('.dash-sidebar');
    sidebar?.classList.toggle('open');
}

// ============================================
// TOAST NOTIFICATIONS
// ============================================
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    toast.className = `alert alert-${type} flash-alert position-fixed shadow-lg`;
    toast.style.cssText = 'top:90px;right:20px;z-index:9999;min-width:300px;animation:slideInRight 0.3s ease;';
    toast.innerHTML = `<i class="fas ${icons[type] || icons.info} me-2"></i>${message}
        <button type="button" class="btn-close ms-auto" onclick="this.parentElement.remove()"></button>`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 4000);
}
