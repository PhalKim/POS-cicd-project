import { beforeEach, describe, expect, it } from 'vitest';
import { mount } from '@vue/test-utils';
import LocaleSwitcher from './LocaleSwitcher.vue';
import { createAppI18n, initialLocale, LOCALE_STORAGE_KEY } from '../i18n';

describe('LocaleSwitcher', () => {
    beforeEach(() => {
        localStorage.clear();
        document.documentElement.lang = 'km';
    });

    it('switches to English, saves the choice, and updates the page language', async () => {
        const i18n = createAppI18n('km');
        const wrapper = mount(LocaleSwitcher, { global: { plugins: [i18n] } });

        await wrapper.get('button[lang="en"]').trigger('click');

        expect(i18n.global.locale.value).toBe('en');
        expect(localStorage.getItem(LOCALE_STORAGE_KEY)).toBe('en');
        expect(document.documentElement.lang).toBe('en');
        expect(wrapper.get('button[lang="en"]').attributes('aria-pressed')).toBe('true');
        expect(wrapper.get('button[lang="km"]').attributes('aria-pressed')).toBe('false');
    });
});

describe('initialLocale', () => {
    beforeEach(() => localStorage.clear());

    it('prefers the saved choice over the server default', () => {
        document.documentElement.lang = 'km';
        localStorage.setItem(LOCALE_STORAGE_KEY, 'en');
        expect(initialLocale()).toBe('en');
    });

    it('falls back to Khmer when neither the saved value nor the server default is supported', () => {
        document.documentElement.lang = 'fr';
        localStorage.setItem(LOCALE_STORAGE_KEY, 'de');
        expect(initialLocale()).toBe('km');
    });
});
