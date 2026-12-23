import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                paper: '#FFFFFF',
                soft: '#F5F6F8',
                'go-dark': '#101820',
                'go-slate': '#182430',
                ink: {
                    DEFAULT: '#101820',
                    muted: '#4A5568',
                },
                rule: '#E2E5EA',
                ipb: {
                    DEFAULT: '#1E3A8A',
                    hover: '#172D6B',
                    deep: '#14275E',
                    soft: '#EBF0FA',
                },
                sv: {
                    DEFAULT: '#C41661',
                    hover: '#A1104F',
                    deep: '#8D0F46',
                    dark: '#E34D8C',
                    soft: '#FCEAF2',
                },
                ocean: {
                    DEFAULT: '#0E5A7A',
                    deep: '#093D54',
                },
                night: {
                    canvas: '#0B1117',
                    surface: '#151F2B',
                    rule: '#263445',
                    ink: '#F4F6F9',
                    muted: '#A4B0C0',
                },
            },
            borderRadius: {
                DEFAULT: '8px',
                sm: '8px',
                md: '12px',
            },
        },
    },

    plugins: [forms],
};
