import { describe, expect, it } from 'vite-plus/test';
import { i18n, SUPPORTED_LOCALES } from './index';

function messageKeys(messages: object, prefix = ''): string[] {
    return Object.entries(messages).flatMap(([key, value]) =>
        typeof value === 'string'
            ? [`${prefix}${key}`]
            : messageKeys(value as object, `${prefix}${key}.`),
    );
}

const components = import.meta.glob<string>('../**/*.vue', {
    query: '?raw',
    import: 'default',
    eager: true,
});

// Only keys written out in full: a key built from a variable cannot be read here.
const usedKeys = Object.values(components).flatMap((source) =>
    [...source.matchAll(/\bt\(\s*'([\w.]+)'/g)].map((match) => match[1]),
);

describe.each(SUPPORTED_LOCALES)('%s translations', (locale) => {
    it('exist for every key that a component uses', () => {
        const keys = messageKeys(i18n.global.messages.value[locale]);

        expect(usedKeys.length).toBeGreaterThan(0);
        expect(usedKeys.filter((key) => !keys.includes(key))).toEqual([]);
    });

    // Vue I18n compiles a message when a page first uses it, so a message with
    // an unescaped special character such as @ breaks that page in the browser.
    it('all render without errors', () => {
        const keys = messageKeys(i18n.global.messages.value[locale]);
        const broken = keys.filter((key) => {
            try {
                i18n.global.t(key, {}, { locale });

                return false;
            } catch {
                return true;
            }
        });

        expect(keys.length).toBeGreaterThan(0);
        expect(broken).toEqual([]);
    });

    it('show the @ sign in email placeholders', () => {
        expect(
            i18n.global.t('auth.register.emailPlaceholder', {}, { locale }),
        ).toBe('admin@company.com');
    });
});
