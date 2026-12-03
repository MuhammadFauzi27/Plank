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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Oranye dibuat sedikit lebih kalem dari bawaan Tailwind
                orange: {
                    50: '#fff8f1',
                    100: '#ffeedd',
                    200: '#fbd9b8',
                    300: '#f6bd8c',
                    400: '#ee9f60',
                    500: '#e5883f',
                    600: '#d2742b',
                    700: '#b25e20',
                    800: '#8c4a1b',
                    900: '#6d3a17',
                },
            },
        },
    },

    plugins: [forms],
};
