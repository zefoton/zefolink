import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Sortable from 'sortablejs';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate } from 'motion';

gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.Chart = Chart;
window.Sortable = Sortable;

// =========================================================
// Custom short code availability checker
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
// Username availability checker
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
            this.reset();
        }
    },

    reset() {
        this.status = 'idle';
        this.message = '';
    },
}));

// =========================================================
// Global confirmation dialog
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

// Zefoton Chart palette
window.zefotonChartColors = ['#3B5BFF', '#00B67A', '#6B85FF', '#9EB2FF', '#F6B94E', '#0044FF', '#34D399', '#EF4444', '#B4B8C2', '#6E737D'];
window.beznChartColors = window.zefotonChartColors;

// =========================================================
// Clipboard helper
// =========================================================
window.copyToClipboard = async function (text) {
    if (navigator.clipboard && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (e) {
            // fallback below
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
// Zefoton Motion & Interactive System
// =========================================================
function initNeonBentoCards() {
    document.querySelectorAll('.zf-bento-card').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--mx', `${x}%`);
            card.style.setProperty('--my', `${y}%`);
        });
    });
}

function initSectionDots() {
    const sections = Array.from(document.querySelectorAll('[data-fullpage-section]'));
    const dotsWrap = document.getElementById('zf-section-dots');
    if (! sections.length || ! dotsWrap) return;

    const dots = Array.from(dotsWrap.querySelectorAll('[data-dot-target]'));
    const setActive = (id) => {
        dots.forEach((dot) => {
            const active = dot.dataset.dotTarget === id;
            dot.classList.toggle('h-6', active);
            dot.classList.toggle('w-2.5', active);
            dot.classList.toggle('bg-[#3B5BFF]', active);
            dot.classList.toggle('h-2', ! active);
            dot.classList.toggle('w-2', ! active);
            dot.classList.toggle('bg-[#3C3E42]', ! active);
        });
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                setActive(entry.target.id);
            }
        });
    }, { threshold: 0.45 });

    sections.forEach((sec) => observer.observe(sec));
}

function initZefotonMotion() {
    // Admin console: zero scroll effects, zero Lenis, zero GSAP/Motion animations.
    if (document.body.dataset.zfMotion === 'admin') {
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reducedMotion) {
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    // Lenis smooth inertial scroll (public pages only)
    const isPublic = document.body.dataset.zfMotion === 'public';
    if (isPublic) {
        const lenis = new Lenis({
            duration: 1.15,
            wheelMultiplier: 0.95,
            touchMultiplier: 1.5,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        });

        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);
    }

    // Top scroll progress bar
    const progressBar = document.getElementById('zf-scroll-progress');
    if (progressBar) {
        gsap.to(progressBar, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.15,
            },
        });
    }

    // Hero entrance stagger
    const heroItems = document.querySelectorAll('[data-hero-stagger]');
    if (heroItems.length) {
        gsap.fromTo(
            heroItems,
            { y: 20, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.75,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform',
            }
        );
    }

    // Continuous orbital rings
    document.querySelectorAll('[data-orbit]').forEach((el) => {
        gsap.to(el, { rotation: 360, duration: 48, repeat: -1, ease: 'none' });
    });
    document.querySelectorAll('[data-orbit-reverse]').forEach((el) => {
        gsap.to(el, { rotation: -360, duration: 64, repeat: -1, ease: 'none' });
    });

    // Parallax layers
    document.querySelectorAll('[data-scroll-layer]').forEach((el) => {
        const speed = parseFloat(el.dataset.speed || '0.15');
        gsap.to(el, {
            yPercent: speed * 100,
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    });

    // Scroll scale elements
    document.querySelectorAll('[data-scroll-scale]').forEach((el) => {
        gsap.fromTo(
            el,
            { scale: 0.965 },
            {
                scale: 1,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 85%',
                    end: 'top 45%',
                    scrub: true,
                },
            }
        );
    });

    // Scroll reveal elements
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        const dir = el.dataset.reveal;
        const delay = parseInt(el.dataset.revealDelay || '0', 10) * 0.08;
        const fromVars = { opacity: 0, y: dir === 'left' || dir === 'right' ? 0 : 26 };
        if (dir === 'left') fromVars.x = -24;
        if (dir === 'right') fromVars.x = 24;

        gsap.fromTo(el, fromVars, {
            opacity: 1,
            x: 0,
            y: 0,
            duration: 0.7,
            delay,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
    });

    // Tactile button press & card hover lift via Motion
    document.querySelectorAll('.rounded-full').forEach((btn) => {
        if (btn.tagName === 'A' || btn.tagName === 'BUTTON') {
            btn.addEventListener('pointerdown', () => {
                animate(btn, { scale: 0.97 }, { duration: 0.1 });
            });
            btn.addEventListener('pointerup', () => {
                animate(btn, { scale: 1 }, { duration: 0.14 });
            });
            btn.addEventListener('pointerleave', () => {
                animate(btn, { scale: 1 }, { duration: 0.14 });
            });
        }
    });

    document.querySelectorAll('.zf-bento-card').forEach((card) => {
        card.addEventListener('pointerenter', () => {
            animate(card, { y: -3 }, { duration: 0.22, ease: [0.16, 1, 0.3, 1] });
        });
        card.addEventListener('pointerleave', () => {
            animate(card, { y: 0 }, { duration: 0.22, ease: [0.16, 1, 0.3, 1] });
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initNeonBentoCards();
    initSectionDots();
    initZefotonMotion();
});
