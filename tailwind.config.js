import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './storage/framework/views/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './resources/views/livewire/**/*.blade.php',
    ],

    safelist: [
        // success
        'bg-green-100', 'border-green-200', 'text-green-800', 'text-green-600',
        // error
        'bg-red-100', 'border-red-200', 'text-red-800', 'text-red-600',
        // warning
        'bg-yellow-100', 'border-yellow-200', 'text-yellow-800', 'text-yellow-600',
        // info
        'bg-blue-100', 'border-blue-200', 'text-blue-800', 'text-blue-600',
        'bg-xgreen', 'text-xgreen', 'border-xgreen',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            height: {
                '160': '10rem',
            },
            colors: {
                xred: {
                    DEFAULT: '#dc2626',
                    600: '#dc0714',
                    700: '#b91c1c',
                    800: '#991b1b'
                },
                xpink: {
                    DEFAULT: '#D70055'
                },
                xblack: {
                    DEFAULT: '#0c0c0c',
                },
                xgray: {
                    DEFAULT: '#374151',
                    light: '#6b7280',
                },
                xwhite: {
                    DEFAULT: '#f3f4f6'
                },
                xgreen: {
                    DEFAULT:'#009c84' //#600
                }
            },
        },
    },

    plugins: [forms, typography],
};
