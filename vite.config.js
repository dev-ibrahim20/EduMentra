import { readdirSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

const webImages = readdirSync(new URL('./resources/images/', import.meta.url), {
    withFileTypes: true,
})
    .filter((file) => file.isFile())
    .map((file) => `resources/images/${file.name}`);

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin.css',
                'resources/js/admin.js',
                'resources/css/web/bootstrap.min.css',
                'resources/css/web/all.min.css',
                'resources/css/web/index.css',
                'resources/css/web/blog-details.css',
                'resources/js/web/bootstrap.bundle.min.js',
                'resources/js/web/index.js',
                'resources/js/web/visit-tracker.js',
                ...webImages,
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
