import eslint from '@eslint/js';
import stylistic from '@stylistic/eslint-plugin';
import tseslint from 'typescript-eslint';

export default tseslint.config(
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
            "no-prototype-builtins": "off",
            "no-magic-numbers": ["warn", { "ignore": [-1, 0, 1] }],
            '@stylistic/arrow-parens': ['error', 'as-needed'],
            "prefer-const": ["error", {
                "destructuring": "all"
            }],
            "@typescript-eslint/no-unused-vars": ["error", { "args": "none" }],
            '@stylistic/no-multiple-empty-lines': ['error', { maxBOF: 1 }],
        },
    }
);
