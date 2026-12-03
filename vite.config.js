import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/website.css',
                'resources/js/website.js',
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: ['Modules/*/resources/views/**', 'Modules/*/routes/**'],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
