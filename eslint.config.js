import js from '@eslint/js';
import skipFormatting from '@vue/eslint-config-prettier/skip-formatting';
import {
    defineConfigWithVueTs,
    vueTsConfigs,
} from '@vue/eslint-config-typescript';
import pluginVue from 'eslint-plugin-vue';

/*
 * The same checks as before eslint 9: the essential rules of Vue, the recommended
 * rules of JavaScript and TypeScript, and none about formatting, which Prettier owns.
 */
export default defineConfigWithVueTs(
    {
        name: 'app/files-to-lint',
        files: ['**/*.{js,ts,vue}'],
    },
    {
        name: 'app/files-to-ignore',
        ignores: ['resources/js/Routes/**'],
    },
    pluginVue.configs['flat/essential'],
    js.configs.recommended,
    vueTsConfigs.recommended,
    skipFormatting,
    {
        name: 'app/rules',
        rules: {
            'vue/multi-word-component-names': 'off',
            'no-undef': 'off',
            // tsconfig has verbatimModuleSyntax, so a type is imported with `import type`.
            '@typescript-eslint/consistent-type-imports': 'error',
        },
    },
);
