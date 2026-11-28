import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        wayfinder({
            formVariants: true,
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
    ]),
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    lint: {
        ignorePatterns: [
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'resources/js/actions/**',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
        rules: {
            'typescript/consistent-type-definitions': ['error', 'interface'],
            'typescript/consistent-type-imports': 'error',
            'typescript/explicit-function-return-type': 'error',
            'typescript/explicit-module-boundary-types': 'error',
            'typescript/no-explicit-any': 'error',
            'typescript/no-non-null-assertion': 'error',
            'typescript/no-unsafe-argument': 'error',
            'typescript/no-unsafe-assignment': 'error',
            'typescript/no-unsafe-call': 'error',
            'typescript/no-unsafe-member-access': 'error',
            'typescript/no-unsafe-return': 'error',
            'typescript/strict-boolean-expressions': 'error',
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        // What Boost, Wayfinder and the build write is left as they write it.
        ignorePatterns: [
            '.ai/mcp/**',
            '.claude/**',
            '.junie/**',
            '.mcp.json',
            'AGENTS.md',
            'CLAUDE.md',
            'boost.json',
            'composer.json',
            'public/**',
            'resources/js/actions/**',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        sortImports: true,
        sortTailwindcss: {
            stylesheet: 'resources/css/app.css',
        },
    },
});
