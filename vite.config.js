import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react'; // ← CETTE LIGNE ÉTAIT MANQUANTE !

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/comments.jsx',
            ],
            refresh: true,

        }),
        react(), // ← INDISPENSABLE pour JSX
    ],
});
