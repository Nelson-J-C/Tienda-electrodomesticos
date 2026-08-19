import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Los archivos CSS y JS que se van a usar
                "resources/css/app.css",
                "resources/css/auth.css",
                "resources/css/errors.css",

                "resources/js/app.js",
                "resources/js/theme.js",
                "resources/js/components/app-sidebar.js",
                "resources/js/components/password-show-hidden.js",
                "resources/js/components/user-create-password-toggle.js",
            ],
            refresh: true,
            fonts: [
                bunny("Instrument Sans", {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
