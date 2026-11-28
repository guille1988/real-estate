import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        wayfinder({
            path: 'resources/js/Routes',
        }),
        laravel({
            input: 'resources/js/app.ts',
            refresh: true,
            /*
             * Preloaded through @fonts, so the first paint already uses it, with a
             * fallback of the same measures in case it arrives late. Declared at 400
             * only, as it always was: the browser draws the bold text from it.
             */
            fonts: [
                local('Urbanist', {
                    variants: [
                        {
                            src: 'resources/fonts/Urbanist/Urbanist.woff2',
                            weight: 400,
                            style: 'normal',
                        },
                    ],
                }),
            ],
        }),
        inertia(),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
