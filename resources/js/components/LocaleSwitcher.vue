<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { LOCALE_STORAGE_KEY, SUPPORTED_LOCALES, type Locale } from '../i18n';

const { t, locale } = useI18n();

const labels: Record<Locale, string> = { km: 'ខ្មែរ', en: 'English' };

function select(next: Locale): void {
    locale.value = next;
    localStorage.setItem(LOCALE_STORAGE_KEY, next);
    document.documentElement.lang = next;
}
</script>

<template>
    <div role="group" :aria-label="t('app.language')" class="flex gap-1 rounded-lg bg-slate-100 p-1">
        <button
            v-for="code in SUPPORTED_LOCALES"
            :key="code"
            type="button"
            :lang="code"
            :aria-pressed="locale === code"
            class="min-h-11 rounded-md px-4 text-sm font-semibold transition-colors"
            :class="locale === code ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
            @click="select(code)"
        >
            {{ labels[code] }}
        </button>
    </div>
</template>
