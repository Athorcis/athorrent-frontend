import eslint from '@eslint/js';
import globals from 'globals';
import stylistic from '@stylistic/eslint-plugin';
import tseslint from 'typescript-eslint';

export default tseslint.config(
    {
        ignores: ['cypress/fixtures/**'],
    },
    eslint.configs.recommended,
    tseslint.configs.recommended,
    stylistic.configs.customize({
        indent: 4,
        quotes: 'single',
        semi: true,
        commaDangle: 'always-multiline',
    }),
    {
        rules: {
            '@stylistic/arrow-parens': ['error', 'as-needed'],
            '@stylistic/no-multiple-empty-lines': ['error', { maxBOF: 1 }],
        },
    },
    {
        files: ['**/*.ts'],
        languageOptions: {
            globals: {
                ...globals.browser,
                ...globals.mocha,
                ...globals.node,
                Cypress: 'readonly',
                cy: 'readonly',
            },
        },
        rules: {
            '@typescript-eslint/no-unused-vars': ['error', { args: 'none' }],
            'no-magic-numbers': ['warn', { ignore: [-1, 0, 1] }],
        },
    },
);
