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
        colors: {
            cream: '#FDF8F3',
            sand: '#F5EDE4',
            warm: {
                50:  '#FFF9F2',
                100: '#FDEBD8',
                200: '#F9D5B3',
                300: '#F3B985',
                400: '#E8965A',
                500: '#D97A3A',
                600: '#B85F28',
                700: '#8F461C',
            },
        },
        fontFamily: {
            sans: ['Nunito', 'system-ui', 'sans-serif'],
            serif: ['Playfair Display', 'Georgia', 'serif'],
        },
    },  
},

    plugins: [forms],
};
