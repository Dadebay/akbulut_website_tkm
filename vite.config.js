import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/sass/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    resolve: {
        alias: [
            {
                find: /^~(.*)$/,
                replacement: '$1',
            },
        ],
    },
    build: {
        // Minify production builds
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,   // console.log'ları üretimden kaldır
                drop_debugger: true,
            },
        },
        rollupOptions: {
            output: {
                // Büyük kütüphaneleri ayrı chunk'a ayır (cache etmek için)
                manualChunks: {
                    vendor: ['bootstrap'],
                },
            },
        },
        // CSS'i de minify et
        cssMinify: true,
        // Chunk uyarı limitini artır
        chunkSizeWarningLimit: 1000,
    },
});
