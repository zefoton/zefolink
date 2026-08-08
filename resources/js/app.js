import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Chart = Chart;
window.Sortable = Sortable;

// =========================================================
// Custom short code availability — shared by the public homepage form and the
// dashboard create form so both reject reserved/taken codes before submit.
// =========================================================
Alpine.data('codeChecker', (endpoint, open = false, initial = '') => ({
    open,
    code: initial || '',
    status: 'idle',
    message: '',
    suggestions: [],

    init() {
        if (this.code) {
            this.check();
        }
    },

    async check() {
        const code = this.code.trim();

        if (! code) {
            this.reset();
            return;
        }

        this.status = 'checking';

        try {
            const { data } = await axios.get(endpoint, { params: { code } });
            this.status = data.available ? 'available' : 'unavailable';
            this.message = data.message || '';
            this.suggestions = data.suggestions || [];
        } catch (e) {
            // Network hiccup — let the server decide on submit.
            this.reset();
        }
    },

    reset() {
        this.status = 'idle';
        this.message = '';
        this.suggestions = [];
    },

    canSubmit() {
        return this.status !== 'unavailable';
    },
}));

// =========================================================
// Username availability — live check on the register form so a taken
// username (user or biolink) is rejected before the form is submitted.
// =========================================================
Alpine.data('usernameChecker', (endpoint, open = false, initial = '') => ({
    open,
    username: initial || '',
    status: 'idle',
    message: '',

    init() {
        if (this.username) {
            this.check();
        }
    },

    async check() {
        const username = this.username.trim();

        if (! username) {
            this.reset();
            return;
        }

        this.status = 'checking';

        try {
            const { data } = await axios.get(endpoint, { params: { username } });
            this.status = data.available ? 'available' : 'unavailable';
            this.message = data.message || '';
        } catch (e) {
            // Network hiccup — let the server decide on submit.
            this.reset();
        }
    },

    reset() {
        this.status = 'idle';
        this.message = '';
    },
}));

// =========================================================
// Global confirmation dialog — replaces confirm()/prompt()
// for every destructive action. Opened via window.confirmDialog().
// =========================================================
Alpine.store('confirm', {
    open: false,
    title: '',
    message: '',
    confirmText: 'Ya, lanjutkan',
    cancelText: 'Batal',
    danger: false,
    inputLabel: null,
    inputPlaceholder: '',
    inputRequired: false,
    callback: null,

    ask({
        title,
        message = '',
        confirmText,
        cancelText,
        danger = false,
        inputLabel = null,
        inputPlaceholder = '',
        inputRequired = false,
        callback,
    }) {
        this.title = title || 'Konfirmasi';
        this.message = message;
        this.confirmText = confirmText || (danger ? 'Hapus' : 'Ya, lanjutkan');
        this.cancelText = cancelText || 'Batal';
        this.danger = danger;
        this.inputLabel = inputLabel;
        this.inputPlaceholder = inputPlaceholder;
        this.inputRequired = inputRequired;
        this.callback = callback;
        this.open = true;

        if (inputLabel) {
            setTimeout(() => {
                const el = document.getElementById('confirm-input');
                if (el) el.focus();
            }, 50);
        }
    },

    accept() {
        let value;
        if (this.inputLabel) {
            const el = document.getElementById('confirm-input');
            value = el ? el.value : '';
            if (this.inputRequired && ! value.trim()) {
                return;
            }
        }
        const cb = this.callback;
        this.close();
        if (cb) cb(value);
    },

    cancel() {
        this.close();
    },

    close() {
        this.open = false;
        this.callback = null;
    },
});

window.confirmDialog = (opts) => Alpine.store('confirm').ask(opts);

Alpine.start();

window.beznChartColors = ['#6366f1', '#ec4899', '#95a35a', '#f59e0b', '#3b82f6', '#a78bfa', '#5e7059', '#ef4444', '#eab308', '#64748b'];

// =========================================================
// Clipboard helper — Clipboard API with execCommand fallback
// =========================================================
window.copyToClipboard = async function (text) {
    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (e) {
            // fall through to legacy path
        }
    }

    try {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const ok = document.execCommand('copy');
        document.body.removeChild(textarea);
        return ok;
    } catch (e) {
        return false;
    }
};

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
    initScrollReveal();
    initProximityEffects();
    initMorphicDashboard();
    initFormMorphing();
    initAdaptiveTypography();
    initRippleEffects();
});
