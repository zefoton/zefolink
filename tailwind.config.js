import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/**
 * Design tokens
 * -------------
 * Dark-only interface built on a neutral ink surface with a single cool accent.
 *
 *   ink      surfaces          #1B1D21 → #23252A → #35363B
 *   ice      primary accent    #B2D5FF
 *   iris     secondary accent  #C1DDFF → #DFD1FF
 *   text     #F7F8F8           muted #8A8F98
 *
 * The legacy `nature` / `bio` / `morph` / `brand` / `accent` families are kept
 * as aliases so existing markup keeps resolving; each now points into the new
 * palette instead of the old biophilic one.
 */

const ink = {
    50: '#F7F8F8',
    100: '#E6E7EA',
    200: '#C8CBD1',
    300: '#A4A9B3',
    400: '#8A8F98',
    500: '#6B7079',
    600: '#4C505A',
    700: '#35363B',
    800: '#23252A',
    900: '#1B1D21',
    950: '#141519',
};

const ice = {
    50: '#F2F8FF',
    100: '#E2EFFF',
    200: '#C1DDFF',
    300: '#B2D5FF',
    400: '#8FBFF7',
    500: '#6BA5E8',
    600: '#4E86C9',
    700: '#3A669B',
    800: '#2A4A6F',
    900: '#1E3450',
    950: '#152435',
};

const iris = {
    50: '#F7F4FF',
    100: '#EFE9FF',
    200: '#DFD1FF',
    300: '#C9B6F5',
    400: '#AE97E4',
    500: '#937BCB',
    600: '#7761A8',
    700: '#5B4A80',
    800: '#41355C',
    900: '#2E2642',
    950: '#1F1A2C',
};

export default {
    darkMode: 'class',
    /*
     * Every colour class is now written literally in the markup (see
     * components/stat.blade.php for the one place that used to interpolate
     * them), so Tailwind's scanner finds them on its own and no safelist is
     * needed. Dropping it keeps the built stylesheet roughly 10x smaller.
     */
    safelist: [],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ink,
                ice,
                iris,

                // The interface is dark-only, so the neutral ramp is remapped
                // onto the ink surfaces rather than Tailwind's default gray.
                gray: ink,

                // Legacy aliases — kept so existing views keep resolving.
                brand: ice,
                accent: iris,
                morph: ice,
                nature: ink,
                bio: ink,
            },
            fontSize: {
                // Type scale from the design brief: 64 / 24 / 16 with tight
                // display tracking and a generous 1.6 body rhythm.
                'display': ['4rem', { lineHeight: '1', letterSpacing: '-0.088em', fontWeight: '510' }],
                'display-lg': ['4.5rem', { lineHeight: '1', letterSpacing: '-0.022em', fontWeight: '510' }],
                'title': ['1.5rem', { lineHeight: '1.25', letterSpacing: '-0.02em', fontWeight: '590' }],
                'heading': ['1.25rem', { lineHeight: '1.33', letterSpacing: '-0.012em', fontWeight: '590' }],
                'subhead': ['1rem', { lineHeight: '1.5', letterSpacing: '0', fontWeight: '590' }],
            },
            fontWeight: {
                // Inter variable weights used by the brief.
                medium: '510',
                semibold: '590',
            },
            lineHeight: {
                relaxed: '1.6',
            },
            letterSpacing: {
                tightest: '-0.022em',
            },
            opacity: {
                // Tint strength used by the badge / stat accents.
                12: '0.12',
            },
            spacing: {
                // 4px rhythm — the brief's 4/8/12/16/20/24/32 scale.
                '4.5': '1.125rem',
                '18': '4.5rem',
            },
            maxWidth: {
                shell: '1351px',
            },
            borderRadius: {
                // Radius vocabulary: chip 4px, input 6px, card 8px, button pill.
                chip: '4px',
                input: '6px',
                card: '8px',
                panel: '12px',
            },
            boxShadow: {
                // Elevation is expressed as a hairline inset rather than a drop
                // shadow, so surfaces stay flat and separation stays crisp.
                subtle: 'inset 0 0 0 1px #23252A',
                hairline: 'inset 0 0 0 1px #35363B',
                soft: '0 4px 12px rgba(0, 0, 0, 0.10)',
                lift: '0 8px 24px rgba(0, 0, 0, 0.24)',
                focus: '0 0 0 3px rgba(178, 213, 255, 0.18)',
            },
            transitionTimingFunction: {
                standard: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
            },
            transitionDuration: {
                DEFAULT: '160ms',
                fast: '100ms',
                base: '160ms',
            },
            backgroundImage: {
                'gradient-ink': 'linear-gradient(135deg, #08090A 0%, #D0D6E0 100%)',
                'gradient-ice': 'linear-gradient(135deg, #B2D5FF 0%, #DFD1FF 100%)',
                'gradient-surface': 'linear-gradient(180deg, #23252A 0%, #1B1D21 100%)',
            },
            animation: {
                'fade-up': 'fadeUp 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards',
                'scale-in': 'scaleIn 0.16s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards',
                'pulse-soft': 'pulseSoft 4s ease-in-out infinite',
            },
            keyframes: {
                fadeUp: {
                    '0%': { transform: 'translateY(8px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.98)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '0.5' },
                    '50%': { opacity: '0.8' },
                },
            },
        },
    },
    plugins: [forms, typography],
};
