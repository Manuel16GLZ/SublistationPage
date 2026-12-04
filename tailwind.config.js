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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Primary #1E40AF
                primary: {
                    DEFAULT: '#1E40AF',
                    50: '#EEF0FF',
                    100: '#E0E5FF',
                    200: '#C7D0FF',
                    300: '#9FB0FF',
                    400: '#6F86F5',
                    500: '#3B5BD9',
                    600: '#1E40AF',
                    700: '#17338C',
                    800: '#102670',
                    900: '#0A1A52',
                },
                // Secondary #F59E0B
                secondary: {
                    DEFAULT: '#F59E0B',
                    50: '#FFF8EB',
                    100: '#FFEFD1',
                    200: '#FFDDA3',
                    300: '#FFC46B',
                    400: '#FBB03A',
                    500: '#F59E0B',
                    600: '#CC8100',
                    700: '#A36600',
                    800: '#7A4C00',
                    900: '#523300',
                },
                // Tertiary #DB2777
                tertiary: {
                    DEFAULT: '#DB2777',
                    50: '#FFEBF3',
                    100: '#FFD6E7',
                    200: '#FFAFD0',
                    300: '#FF86B8',
                    400: '#FF4D9B',
                    500: '#DB2777',
                    600: '#BA1263',
                    700: '#96004F',
                    800: '#70003B',
                    900: '#470026',
                },
                // Neutral #0F172A
                ink: {
                    DEFAULT: '#0F172A',
                    50: '#F1F4FF',
                    100: '#E3E7F8',
                    200: '#C7CEE4',
                    300: '#A5ADC7',
                    400: '#7C859F',
                    500: '#5B647D',
                    600: '#434B63',
                    700: '#2D344A',
                    800: '#1A2036',
                    900: '#0F172A',
                },
                surface: '#E9ECFF',
            },
            boxShadow: {
                soft: '0 10px 30px -12px rgba(30, 64, 175, 0.25)',
                lift: '0 24px 50px -20px rgba(30, 64, 175, 0.45)',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                float: 'float 5s ease-in-out infinite',
                'fade-up': 'fade-up .8s ease-out both',
            },
        },
    },

    plugins: [forms],
};
