import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [

                // CSS
                'resources/css/app.css',
                'resources/css/landing.css',
                'resources/css/dashboard.css',
                'resources/css/consultation.css',
                'resources/css/profile.css',
                'resources/css/article.css',

                // Javascript
                'resources/js/app.js',
                'resources/js/dashboard.js',
                'resources/js/consultation.js',
                'resources/js/profile.js',
                'resources/js/article.js',
                'resources/js/screening.js',

            ],
            refresh: true,
        }),
    ],
});