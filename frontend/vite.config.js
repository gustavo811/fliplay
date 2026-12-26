import { resolve } from 'node:path';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [tailwindcss()],
    build: {
        rollupOptions: {
            input: {
                main: resolve(import.meta.dirname, 'index.html'),
                login: resolve(import.meta.dirname, 'login/index.html'),
                register: resolve(import.meta.dirname, 'register/index.html'),
                collection: resolve(import.meta.dirname, 'my-collection/index.html'),
                creatorStudio: resolve(import.meta.dirname, 'creator-studio/index.html'),
            },
        },
    },
});
