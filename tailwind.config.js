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
                sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                ink: { DEFAULT: '#15181e', 2: '#1c2027', hover: '#2a303b' },
                brass: { DEFAULT: '#c9a55c', light: '#f0dfb4', deep: '#8f6a28', soft: '#f6edd9' },
                canvas: '#f5f3ee',
                line: { DEFAULT: '#e8e4da', strong: '#d8d2c3' },
            },
        },
    },

    plugins: [forms],
};
