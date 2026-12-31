import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: ['resources/views/**', '../server/app/**', '../server/routes/**'],
            publicDirectory: '../server/public',
            buildDirectory: 'build',
            hotFile: '../server/public/hot',
        }),
        tailwindcss(),
    ],
    envDir: '..',
    build: { emptyOutDir: true },
    server: {
        fs: { allow: ['..'] },
        watch: {
            ignored: ['**/server/storage/framework/views/**'],
        },
    },
});
