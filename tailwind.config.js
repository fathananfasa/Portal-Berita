import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Bricolage Grotesque"', ...defaultTheme.fontFamily.sans],
                display: ['"Bricolage Grotesque"', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', 'Georgia', ...defaultTheme.fontFamily.serif],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                paper: {
                    DEFAULT: '#EEEFE7',
                    raised: '#F8F9F3',
                    deep: '#E1E3D7',
                },
                ink: {
                    DEFAULT: '#111A15',
                    soft: '#39463F',
                    muted: '#5F6A62',
                },
                line: {
                    DEFAULT: '#D2D5C6',
                    strong: '#B2B8A6',
                },
                accent: {
                    DEFAULT: '#C8401A',
                    dark: '#A43010',
                    soft: '#F4DDD2',
                },
                moss: {
                    DEFAULT: '#1E4638',
                    soft: '#DCE6DA',
                    dark: '#133028',
                },
                signal: {
                    green: '#1B6B4D',
                    amber: '#8A5400',
                    red: '#A3261B',
                },
            },
            borderRadius: {
                xs: '2px',
                sm: '3px',
                DEFAULT: '4px',
                md: '6px',
                lg: '10px',
            },
            boxShadow: {
                card: '0 1px 0 rgba(17, 26, 21, 0.05), 0 16px 32px -24px rgba(17, 26, 21, 0.45)',
                float: '0 2px 0 rgba(17, 26, 21, 0.04), 0 24px 48px -28px rgba(17, 26, 21, 0.4)',
            },
            maxWidth: {
                reading: '68ch',
                shell: '1280px',
            },
            spacing: {
                18: '4.5rem',
                22: '5.5rem',
            },
        },
    },

    plugins: [forms],
};
