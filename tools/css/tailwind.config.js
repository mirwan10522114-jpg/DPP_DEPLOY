const path = require('path');

const root = path.resolve(__dirname, '../..').replace(/\\/g, '/');

module.exports = {
    content: [`${root}/pages/**/*.php`, `${root}/includes/**/*.php`],
    theme: {
        extend: {
            colors: {
                navy: {
                    950: '#071322',
                    900: '#09182B',
                    850: '#0A1C32',
                    800: '#0E223B',
                    700: '#162F4F',
                },
                gold: {
                    300: '#EDD093',
                    400: '#DFB465',
                    500: '#CFA04E',
                    600: '#B8893A',
                    700: '#966D28',
                },
                cream: {
                    50: '#FBFAF8',
                    100: '#F6F2EA',
                    200: '#EDE6D8',
                },
            },
            fontFamily: {
                display: ['Archivo', 'Arial', 'Helvetica', 'sans-serif'],
                sans: ['Archivo', 'Arial', 'Helvetica', 'sans-serif'],
            },
            boxShadow: {
                'card-soft': '0 4px 24px rgba(9, 24, 43, 0.045)',
                'card-hover': '0 14px 34px rgba(9, 24, 43, 0.09)',
            },
        },
    },
    plugins: [require('@tailwindcss/forms')],
};
