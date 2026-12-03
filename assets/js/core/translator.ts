import { createTranslator } from '@symfony/ux-translator';
import { messages, localeFallbacks, defaultLocale } from '../../../var/translations/index.js';

export const t = createTranslator({
    messages,
    localeFallbacks,
    defaultLocale,
}).trans;
