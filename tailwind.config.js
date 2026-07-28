import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    safelist: [
        { pattern: /(bg|text)-(brand|accent|green|blue|amber|red|purple)-(100|300|600)/, variants: ['dark'] },
        { pattern: /bg-(brand|accent|green|blue|amber|red|purple)-900\/40/, variants: ['dark'] },
        { pattern: /from-(brand|accent|green|blue|amber|red|purple)-(100|300|600|900|950)/, variants: ['dark'] },
        { pattern: /to-(brand|accent|green|blue|amber|red|purple)-(100|300|600|900|950)/, variants: ['dark'] },
        { pattern: /bg-(nature|bio|morph)-(50|100|200|300|400|500|600|700|800|900|950)/, variants: ['dark'] },
        { pattern: /text-(nature|bio|morph)-(50|100|200|300|400|500|600|700|800|900|950)/, variants: ['dark'] },
        { pattern: /border-(nature|bio|morph)-(200|300|400|500|600)/, variants: ['dark'] },
        { pattern: /ring-(nature|bio|morph)-(300|400|500|600)/, variants: ['dark'] },
        { pattern: /shadow-(nature|bio|morph)-(sm|md|lg|xl)/, variants: ['dark'] },
    ],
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
                brand: {
                    50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                    400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                    800: '#3730a3', 900: '#312e81',
                },
                accent: {
                    50: '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8', 300: '#f9a8d4',
                    400: '#f472b6', 500: '#ec4899', 600: '#db2777', 700: '#be185d',
                },
                nature: {
                    50: '#f6f7f0', 100: '#e8ebdb', 200: '#d1d7b6', 300: '#b3bd8a',
                    400: '#95a35a', 500: '#78894a', 600: '#5e6c3a', 700: '#44512c',
                    800: '#2a361e', 900: '#1f2a17', 950: '#141c0f',
                },
                bio: {
                    50: '#f5f7f5', 100: '#e3e8e1', 200: '#c7d1c4', 300: '#a3b19e',
                    400: '#7d9178', 500: '#5e7059', 600: '#4a5a46', 700: '#354432',
                    800: '#202e1e', 900: '#141e13', 950: '#0d130c',
                },
                morph: {
                    50: '#f5f3ff', 100: '#ede9fe', 200: '#ddd6fe', 300: '#c4b5fd',
                    400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed', 700: '#6d28d9',
                    800: '#5b21b6', 900: '#4c1d95', 950: '#2e1065',
                },
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'float-delayed': 'float 6s ease-in-out 3s infinite',
                'sway': 'sway 4s ease-in-out infinite',
                'sway-slow': 'sway 8s ease-in-out infinite',
                'drift': 'drift 20s linear infinite',
                'pulse-soft': 'pulseSoft 3s ease-in-out infinite',
                'morph': 'morph 8s ease-in-out infinite',
                'morph-grow': 'morphGrow 12s ease-in-out infinite',
                'gradient-shift': 'gradientShift 8s ease infinite',
                'leaf-fall': 'leafFall 12s linear infinite',
                'ripple': 'ripple 2s ease-out infinite',
                'grow': 'grow 1.5s ease-out forwards',
                'fade-up': 'fadeUp 0.8s ease-out forwards',
                'scale-in': 'scaleIn 0.6s ease-out forwards',
                'blob-morph': 'blobMorph 15s ease-in-out infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                sway: {
                    '0%, 100%': { transform: 'rotate(-3deg)' },
                    '50%': { transform: 'rotate(3deg)' },
                },
                drift: {
                    '0%': { transform: 'translate(0, 0) rotate(0deg)' },
                    '25%': { transform: 'translate(10px, -15px) rotate(5deg)' },
                    '50%': { transform: 'translate(0px, -30px) rotate(0deg)' },
                    '75%': { transform: 'translate(-10px, -15px) rotate(-5deg)' },
                    '100%': { transform: 'translate(0, 0) rotate(0deg)' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '0.6', transform: 'scale(1)' },
                    '50%': { opacity: '0.8', transform: 'scale(1.05)' },
                },
                morph: {
                    '0%, 100%': { borderRadius: '60% 40% 30% 70% / 60% 30% 70% 40%' },
                    '25%': { borderRadius: '30% 60% 70% 40% / 50% 60% 30% 60%' },
                    '50%': { borderRadius: '50% 60% 30% 60% / 30% 60% 70% 40%' },
                    '75%': { borderRadius: '60% 40% 60% 30% / 60% 40% 30% 70%' },
                },
                morphGrow: {
                    '0%, 100%': { transform: 'scale(1) rotate(0deg)', borderRadius: '60% 40% 30% 70% / 60% 30% 70% 40%' },
                    '33%': { transform: 'scale(1.1) rotate(120deg)', borderRadius: '30% 60% 70% 40% / 50% 60% 30% 60%' },
                    '66%': { transform: 'scale(0.95) rotate(240deg)', borderRadius: '50% 60% 30% 60% / 30% 60% 70% 40%' },
                },
                gradientShift: {
                    '0%, 100%': { backgroundPosition: '0% 50%' },
                    '50%': { backgroundPosition: '100% 50%' },
                },
                leafFall: {
                    '0%': { transform: 'translateY(-10%) translateX(0) rotate(0deg)', opacity: '0' },
                    '10%': { opacity: '0.7' },
                    '100%': { transform: 'translateY(100vh) translateX(50px) rotate(720deg)', opacity: '0' },
                },
                ripple: {
                    '0%': { transform: 'scale(0.8)', opacity: '0.7' },
                    '100%': { transform: 'scale(2.5)', opacity: '0' },
                },
                grow: {
                    '0%': { transform: 'scale(0.8)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                fadeUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.9)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                blobMorph: {
                    '0%, 100%': { borderRadius: '63% 37% 54% 46% / 55% 48% 52% 45%' },
                    '20%': { borderRadius: '40% 60% 70% 30% / 40% 50% 60% 50%' },
                    '40%': { borderRadius: '50% 50% 30% 70% / 60% 40% 60% 40%' },
                    '60%': { borderRadius: '60% 40% 60% 40% / 70% 30% 70% 30%' },
                    '80%': { borderRadius: '30% 70% 40% 60% / 50% 60% 40% 50%' },
                },
            },
            backgroundImage: {
                'leaf-pattern': "url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2395a35a' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")",
                'wood-grain': "url(\"data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.865 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.865 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%2395a35a' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E\")",
                'water-ripple': "url(\"data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b3bd8a' fill-opacity='0.06'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")",
                'morphism-gradient': 'linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%)',
                'biophilic-gradient': 'linear-gradient(135deg, #d4e6b5 0%, #a3c9a8 25%, #7eb8a2 50%, #8e9eab 75%, #b8c9d9 100%)',
                'nature-gradient': 'linear-gradient(180deg, #f6f7f0 0%, #e8ebdb 50%, #d1d7b6 100%)',
                'morph-card': 'linear-gradient(145deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%)',
            },
            backdropBlur: {
                'xs': '2px',
            },
            borderRadius: {
                'blob': '60% 40% 30% 70% / 60% 30% 70% 40%',
            },
            boxShadow: {
                'nature': '0 4px 20px -2px rgba(94, 112, 89, 0.15)',
                'nature-lg': '0 10px 40px -4px rgba(94, 112, 89, 0.2)',
                'morph': '0 8px 32px -4px rgba(139, 92, 246, 0.2)',
                'morph-lg': '0 16px 64px -8px rgba(139, 92, 246, 0.25)',
                'bio': '0 4px 20px -2px rgba(52, 68, 50, 0.1)',
                'bio-lg': '0 10px 40px -4px rgba(52, 68, 50, 0.15)',
            },
            backdropBlur: {
                'xs': '2px',
                'sm': '4px',
                'md': '8px',
                'lg': '12px',
                'xl': '16px',
            },
        },
    },
    plugins: [forms, typography],
};
