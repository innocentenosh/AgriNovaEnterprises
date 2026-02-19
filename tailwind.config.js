import defaultTheme from 'tailwindcss/defaultTheme'

export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    50:  '#e6f7f0',
                    100: '#b3e6d1',
                    200: '#80d4b3',
                    300: '#4dc295',
                    400: '#26b37d',
                    500: '#009444',   // Main green
                    600: '#007a38',
                    700: '#00602c',
                    800: '#004720',
                    900: '#002e14',
                },

                gold: {
                    50:  '#fdf7e6',
                    100: '#f8e7b3',
                    200: '#f3d780',
                    300: '#eec74d',
                    400: '#e9bb26',
                    500: '#DDA827',   // Main gold
                    600: '#b98c20',
                    700: '#947019',
                    800: '#705412',
                    900: '#4b380c',
                },

                secondary: {
                    50:  '#f4efe9',
                    100: '#d9c7b3',
                    200: '#bf9f7d',
                    300: '#a57747',
                    400: '#8a5d2b',
                    500: '#603913',   // Main brown
                    600: '#4e2f0f',
                    700: '#3b240c',
                    800: '#291808',
                    900: '#170d04',
                },
            },
        },
    },

    plugins: [],
}
