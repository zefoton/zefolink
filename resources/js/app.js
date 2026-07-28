import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Chart = Chart;
window.Sortable = Sortable;

window.beznChartColors = ['#6366f1', '#ec4899', '#95a35a', '#f59e0b', '#3b82f6', '#a78bfa', '#5e7059', '#ef4444', '#eab308', '#64748b'];

// =========================================================
// Nature Splash — organic particles & countdown
// =========================================================
function initSplash() {
    const container = document.getElementById('nature-particles');
    if (!container) return;

    const count = 25;
    const fragment = document.createDocumentFragment();
    for (let i = 0; i < count; i++) {
        const leaf = document.createElement('div');
        const size = Math.random() * 16 + 8;
        leaf.className = 'absolute rounded-full opacity-60';
        leaf.style.width = size + 'px';
        leaf.style.height = size + 'px';
        leaf.style.left = Math.random() * 100 + '%';
        leaf.style.top = -(Math.random() * 40) + 'px';
        leaf.style.background = ['#95a35a', '#a3c9a8', '#78894a', '#b3bd8a', '#7d9178'][Math.floor(Math.random() * 5)];
        leaf.style.animation = `leafFall ${12 + Math.random() * 8}s linear ${Math.random() * 8}s infinite`;
        leaf.style.filter = 'blur(0.5px)';
        fragment.appendChild(leaf);
    }
    container.appendChild(fragment);

    const btn = document.getElementById('splash-skip');
    if (btn) {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const target = btn.getAttribute('href');
            if (target) window.location.href = target;
        });
    }
}

// =========================================================
// Scroll reveal observer
// =========================================================
function initScrollReveal() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.reveal-on-scroll').forEach((el) => observer.observe(el));
}

// =========================================================
// Proximity-aware dashboard elements
// =========================================================
function initProximityEffects() {
    const cards = document.querySelectorAll('.proximity-element');
    cards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const deltaX = (x - centerX) / centerX;
            const deltaY = (y - centerY) / centerY;
            card.style.transform = `translate(${deltaX * 4}px, ${deltaY * 4}px) scale(1.01)`;
            card.style.boxShadow = `${-deltaX * 10}px ${-deltaY * 10}px 30px rgba(149,163,90,0.15)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
            card.style.boxShadow = '';
        });
    });
}

// =========================================================
// Morphing adaptive dashboard
// =========================================================
function initMorphicDashboard() {
    const statCards = document.querySelectorAll('.dashboard-stat');
    const usageHistory = JSON.parse(localStorage.getItem('bezn-dash-usage') || '[]');

    statCards.forEach((card, index) => {
        const usageCount = usageHistory[index] || 0;
        if (usageCount > 3) {
            card.classList.add('dashboard-stat--expanded');
            card.style.gridColumn = 'span 2';
        }
    });

    document.querySelectorAll('.dashboard-stat').forEach((card) => {
        card.addEventListener('click', () => {
            const index = usageHistory.indexOf(card.dataset.statId ?? index);
            const newIndex = Math.max(0, index === -1 ? 0 : index);
            if (index === -1) {
                usageHistory.push(card.dataset.statId ?? index);
            }
            if (usageHistory.length > 10) usageHistory.shift();
            localStorage.setItem('bezn-dash-usage', JSON.stringify(usageHistory));
        });
    });
}

// =========================================================
// Form field morphing
// =========================================================
function initFormMorphing() {
    document.querySelectorAll('.morph-button').forEach((btn) => {
        btn.addEventListener('click', function () {
            if (this.dataset.expanded === 'true') {
                this.style.borderRadius = '';
                this.style.paddingLeft = '';
                this.style.paddingRight = '';
                this.dataset.expanded = 'false';
            }
        });
    });
}

// =========================================================
// Typography adaptive scaling
// =========================================================
function initAdaptiveTypography() {
    const scrollY = window.scrollY;
    const viewportHeight = window.innerHeight;
    const sections = document.querySelectorAll('.adaptive-text');

    sections.forEach((section) => {
        const rect = section.getBoundingClientRect();
        const visibility = Math.max(0, Math.min(1, 1 - rect.top / viewportHeight));
        const scale = 0.9 + visibility * 0.2;
        const opacity = Math.max(0.3, visibility);
        section.style.transform = `scale(${scale})`;
        section.style.opacity = opacity;
    });
}

window.addEventListener('scroll', initAdaptiveTypography, { passive: true });

// =========================================================
// Water ripple effect on interactive elements
// =========================================================
function initRippleEffects() {
    document.querySelectorAll('.bio-interactive').forEach((el) => {
        el.addEventListener('mouseenter', function (e) {
            const ripple = document.createElement('div');
            ripple.className = 'absolute rounded-full bg-nature-400/20 pointer-events-none';
            ripple.style.width = '60px';
            ripple.style.height = '60px';
            ripple.style.left = (e.offsetX - 30) + 'px';
            ripple.style.top = (e.offsetY - 30) + 'px';
            ripple.style.animation = 'ripple 2s ease-out forwards';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 2000);
        });
    });
}

// =========================================================
// Init
// =========================================================
document.addEventListener('DOMContentLoaded', () => {
    initSplash();
    initScrollReveal();
    initProximityEffects();
    initMorphicDashboard();
    initFormMorphing();
    initAdaptiveTypography();
    initRippleEffects();
});
