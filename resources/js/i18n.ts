import { createI18n } from 'vue-i18n';
import en from './locales/en.json';
import km from './locales/km.json';

export const SUPPORTED_LOCALES = ['km', 'en'] as const;
export type Locale = (typeof SUPPORTED_LOCALES)[number];

export const LOCALE_STORAGE_KEY = 'pos.locale';

function isLocale(value: string | null): value is Locale {
    return SUPPORTED_LOCALES.includes(value as Locale);
}

/** The saved choice wins; otherwise use the server default set on <html lang>. */
export function initialLocale(): Locale {
    const saved = localStorage.getItem(LOCALE_STORAGE_KEY);
    if (isLocale(saved)) return saved;
    const fromServer = document.documentElement.lang;
    return isLocale(fromServer) ? fromServer : 'km';
}

export function createAppI18n(locale: Locale = initialLocale()) {
    return createI18n({
        legacy: false,
        locale,
        fallbackLocale: 'en',
        messages: { en, km },
    });
}

export const i18n = createAppI18n();
