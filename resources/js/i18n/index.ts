import { createI18n } from 'vue-i18n';
import ar from './locales/ar';
import en from './locales/en';

export const SUPPORTED_LOCALES = ['en', 'ar'] as const;
export type SupportedLocale = (typeof SUPPORTED_LOCALES)[number];
export type TextDirection = 'ltr' | 'rtl';

export const DEFAULT_LOCALE: SupportedLocale = 'en';

export function normalizeLocale(value: unknown): SupportedLocale {
    if (value === 'ar' || value === 'en') {
        return value;
    }

    return DEFAULT_LOCALE;
}

export function getLocaleDirection(locale: SupportedLocale): TextDirection {
    return locale === 'ar' ? 'rtl' : 'ltr';
}

export function applyDocumentLocale(locale: SupportedLocale): void {
    if (typeof document === 'undefined') {
        return;
    }

    const dir = getLocaleDirection(locale);
    document.documentElement.lang = locale;
    document.documentElement.dir = dir;
}

export const i18n = createI18n({
    legacy: false,
    locale: DEFAULT_LOCALE,
    fallbackLocale: DEFAULT_LOCALE,
    messages: {
        en,
        ar,
    },
});

export function syncI18nLocale(value: unknown): SupportedLocale {
    const locale = normalizeLocale(value);

    if (i18n.global.locale.value !== locale) {
        i18n.global.locale.value = locale;
    }

    applyDocumentLocale(locale);

    return locale;
}
