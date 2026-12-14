import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            // Lately Café "Matcha Moss & Obsidian" palette
            colors: {
                moss: {
                    DEFAULT: "#5F7B47", // main canvas
                    deep: "#4A6636", // darker ambient depth
                    leaf: "#88B063", // primary CTA / active indicators
                },
                obsidian: {
                    DEFAULT: "#141512", // dark panels
                    graphite: "#1F211C", // inner dark surfaces
                },
                mist: {
                    DEFAULT: "#F4F7F0", // light surfaces
                    border: "#E2E8DC", // light borders
                    input: "#C9D2C0", // input borders
                },
                gold: "#EAB308", // pending status
                clay: "#D95D39", // warnings / destructive
            },

            fontFamily: {
                // Interface font (controls, tables)
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                // Editorial headings and prices (existing "font-serif" classes use this too)
                serif: [
                    '"Playfair Display"',
                    "Georgia",
                    ...defaultTheme.fontFamily.serif,
                ],
            },
        },
    },

    plugins: [forms],
};
