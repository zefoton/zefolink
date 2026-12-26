import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/**
 * Zefoton Design System (zefoton-web)
 * Dark-first obsidian palette (#101113) with #3B5BFF brand accent.
 * Legacy color aliases (ink, ice, iris, brand, accent, morph, nature, bio)
 * are mapped onto Zefoton tokens so existing dashboard/admin markup automatically
 * adopts the unified Zefoton visual language.
 */

const zf = {
    canvas: '#101113',
    header: '#07090E',
    surface: '#181A1F',
    card: '#202226',
    'card-alt': '#1E2024',
    subtle: '#232529',
    banner: '#3C3E42',
    border: '#2E3136',
    divider: '#2A2C30',
    text: '#FFFFFF',
    muted: '#B4B8C2',
    dim: '#6E737D',
    prose: '#D4D7DF',
    accent: '#3B5BFF',
    'accent-hover': '#2A4AE8',
    'accent-soft': '#9EB2FF',
    'accent-link': '#6B85FF',
    cobalt: '#0044FF',
    'cobalt-deep': '#0022CC',
    ok: '#00B67A',
    warn: '#F6B94E',
    crit: '#EF4444',
};

const ink = {
    50: '#FFFFFF',
    100: '#E6E8EE',
    200: '#D4D7DF',
    300: '#B4B8C2',
    400: '#8D929D',
    500: '#6E737D',
    600: '#3C3E42',
    700: '#2E3136',
    800: '#202226',
    850: '#1E2024',
    900: '#181A1F',
    950: '#101113',
};

const ice = {
    50: '#F2F5FF',
    100: '#E0E7FF',
    200: '#C4D1FF',
    300: '#9EB2FF',
    400: '#6B85FF',
    500: '#3B5BFF',
    600: '#2A4AE8',
    700: '#1F3AC7',
    800: '#0033EE',
    900: '#0022CC',
    950: '#00188F',
};

const iris = {
    50: '#F2F5FF',
    100: '#E0E7FF',
    200: '#C4D1FF',
    300: '#9EB2FF',
    400: '#6B85FF',
    500: '#3B5BFF',
    600: '#2A4AE8',
    700: '#1F3AC7',
    800: '#0033DD',
    900: '#0022CC',
    950: '#001F99',
};

export default {
    darkMode: 'class',
    safelist: [],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                zf,
                ink,
                ice,
                iris,
                gray: ink,
                // Semantic surface aliases for admin/dashboard views
                surface: '#181A1F',
                'surface-alt': '#1E2024',
                border: '#2E3136',
                danger: '#EF4444',
                // Legacy aliases mapped onto Zefoton palette
                brand: ice,
                accent: ice,
                morph: ice,
                nature: ink,
                bio: ink,
            },
            fontSize: {
                display: ['3.875rem', { lineHeight: '1.08', letterSpacing: '-0.03em', fontWeight: '700' }],
                'display-lg': ['3.875rem', { lineHeight: '1.08', letterSpacing: '-0.03em', fontWeight: '700' }],
                title: ['2rem', { lineHeight: '1.15', letterSpacing: '-0.025em', fontWeight: '700' }],
                heading: ['1.25rem', { lineHeight: '1.3', letterSpacing: '-0.015em', fontWeight: '700' }],
                subhead: ['1rem', { lineHeight: '1.5', letterSpacing: '0', fontWeight: '600' }],
            },
            spacing: {
                '4.5': '1.125rem',
                '18': '4.5rem',
            },
            maxWidth: {
                shell: '1200px',
                prose: '760px',
            },
            borderRadius: {
                chip: '6px',
                input: '14px',
                card: '20px',
                bento: '24px',
                panel: '22px',
            },
            boxShadow: {
                subtle: 'inset 0 1px 0 0 rgba(255, 255, 255, 0.07)',
                hairline: 'inset 0 0 0 1px #2E3136',
                glow: '0 0 28px -6px rgba(59, 91, 255, 0.75)',
                soft: '0 4px 16px rgba(0, 0, 0, 0.25)',
                lift: '0 12px 32px rgba(0, 0, 0, 0.45)',
                focus: '0 0 0 2px #101113, 0 0 0 4px rgba(59, 91, 255, 0.65)',
            },
            transitionTimingFunction: {
                standard: 'cubic-bezier(0.16, 1, 0.3, 1)',
            },
            transitionDuration: {
                DEFAULT: '180ms',
                fast: '120ms',
                base: '220ms',
            },
            animation: {
                'fade-up': 'fadeUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'scale-in': 'scaleIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'pulse-soft': 'pulseSoft 4s ease-in-out infinite',
            },
            keyframes: {
                fadeUp: {
                    '0%': { transform: 'translateY(16px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.97)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '0.55' },
                    '50%': { opacity: '0.9' },
                },
            },
        },
    },
    plugins: [forms, typography],
};
