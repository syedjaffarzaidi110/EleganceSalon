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
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif], // For headings
            },
            colors: {
                'gold': {
                    50: '#FBF8F1',
                    100: '#F5EED9',
                    200: '#EBD9AA',
                    300: '#E0C47C',
                    400: '#D6AF4D',
                    500: '#CC9A1F', // Primary Gold
                    600: '#A37B19',
                    700: '#7A5C12',
                    800: '#523D0C',
                    900: '#291F06',
                },
                'luxury-black': '#121212',
                'luxury-dark': '#1A1A1A',
            },
            backgroundImage: {
                'hero-pattern': "url('/images/hero-bg.jpg')", // Ensure this image exists or use placeholder
            }
        },
    },

    plugins: [forms],
};
