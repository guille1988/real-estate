import forms from '@tailwindcss/forms';
import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Urbanist', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
    safelist: [
        /*
         * The badges of the panel build these three classes from a color name
         * at runtime, so Tailwind cannot find them by reading the templates.
         */
        {
            pattern:
                /^(bg-(green|indigo|yellow|purple|red|blue)-900\/30|text-(green|indigo|yellow|purple|red|blue)-400|ring-(green|indigo|yellow|purple|red|blue)-500\/50)$/,
        },
    ],
};
