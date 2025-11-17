// vite.config.js
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/sass/app.scss", // Jika Anda menggunakan SASS/SCSS
                "resources/js/app.js",
                "resources/css/dashboard.css", // <-- HARUS ADA
            ],
            refresh: true,
        }),
    ],
});
