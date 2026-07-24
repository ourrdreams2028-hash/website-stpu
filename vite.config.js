import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '10.64.112.182',
        hmr: {
            host: '10.64.112.182',
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
