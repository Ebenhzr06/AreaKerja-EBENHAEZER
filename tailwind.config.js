const defaultColors = require('tailwindcss/colors');
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        colors: {
            ...defaultColors,
            primary: {
                50: "#f0f9ff",
                100: "#e0f2fe",
                200: "#bae6fd",
                300: "#7dd3fc",
                400: "#38bdf8",
                500: "#0ea5e9",
                600: "#0284c7",
                700: "#0369a1", // Pastikan baris ini ada
                800: "#075985",
                900: "#0c4a6e",
            },
        },
        extend: {},
    },
    plugins: [require("flowbite/plugin"),
        require('tailwind-scrollbar-hide')

    ],

};
