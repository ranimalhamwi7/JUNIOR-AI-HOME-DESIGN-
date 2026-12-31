import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",

                "resources/css/client/create-project.css",
                "resources/js/client/create-project.js",

                "resources/css/client/project-details.css",
                "resources/js/client/project-details.js",

                "resources/css/client/my-projects.css",
                "resources/js/client/my-projects.js",

                "resources/css/client/ai-chat-demo.blade.css",
                "resources/js/client/ai-chat-demo.blade.js",

                "resources/css/cost-estimation-demo.css",
                "resources/js/cost-estimation-demo.js",

                "resources/css/client/profile.css",
                "resources/js/client/profile.js",
                "resources/js/client/dashboard.js",

                "resources/css/client/messages.css",
                "resources/js/client/messages.js",

                "resources/css/client/offers.css",
                "resources/js/client/offers.js",

                "resources/css/client/compare-offers.css",
                "resources/js/client/compare-offers.js",

                "resources/css/client/engineers.css",
                "resources/js/client/engineers.js",
                "resources/css/client/engineer-profile.css",
                "resources/js/client/engineer-profile.js",

                "resources/css/engineer/dashboard.css",
                "resources/js/engineer/dashboard.js",

                "resources/css/engineer/profile.css",
                "resources/js/engineer/profile.js",

                "resources/css/engineer/chat.css",
                "resources/js/engineer/chat.js",

                "resources/css/admin/dashboard.css",
                "resources/js/admin/dashboard.js",

                "resources/css/admin/engineers.css",
                "resources/js/admin/engineers.js",

                "resources/css/engineer/portfolio.css",
                "resources/js/engineer/portfolio.js",

                "resources/css/engineer/portfolio-manage.css",
                "resources/js/engineer/portfolio-manage.js",
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
