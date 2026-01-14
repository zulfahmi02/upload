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
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'chart': ['chart.js']
                },
                // Optimize chunk naming for better caching
                entryFileNames: 'assets/[name]-[hash].js',
                chunkFileNames: 'assets/[name]-[hash].js',
                assetFileNames: 'assets/[name]-[hash].[ext]'
            }
        },
        chunkSizeWarningLimit: 1000,
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,
                drop_debugger: true,
                pure_funcs: ['console.log', 'console.info', 'console.debug'],
                passes: 2
            },
            mangle: {
                safari10: true
            },
            format: {
                comments: false
            }
        },
        cssCodeSplit: true,
        cssMinify: 'lightningcss',
        sourcemap: false,
        // Enable module preloading
        modulePreload: {
            polyfill: true
        },
        // Increase chunk size for better compression
        assetsInlineLimit: 4096,
        reportCompressedSize: false
    },
    server: {
        host: 'localhost',
        port: 5173,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },

    },
});
