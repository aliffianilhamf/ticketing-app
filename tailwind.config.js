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
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Brand Colors - Consistent Blue Theme
                brand: {
                    DEFAULT: "#1e3a8a", // Primary Blue
                    light: "#3b82f6", // Lighter Blue for accents
                    dark: "#1e3a8a", // Darker Blue for hover/active
                },
                // Legacy colors (kept for compatibility, but mapped to brand)
                "primary-blue": "#1e3a8a",
                "secondary-white": "#EDEDED",
                "button-primary-blue": "#1e3a8a",
                "button-primary-blue-hover": "#1e40af",
                "button-secondary": "#ebeff5",
                "button-secondary-hover": "#e8effa",
            },
        },
    },
    darkMode: "false", // Disable dark mode explicitly
    plugins: [forms],
};
