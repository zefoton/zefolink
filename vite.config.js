import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        allowedHosts: [
            'dev.bezn.me',
            'beznlink.xyz',
            'bezn.me',
            'localhost',
            '127.0.0.1',
        ],
    },
});
