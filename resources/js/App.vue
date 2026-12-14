<script setup lang="ts">
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import LocaleSwitcher from './components/LocaleSwitcher.vue';
import SystemStatus from './components/SystemStatus.vue';

const { t } = useI18n();

watchEffect(() => {
    document.title = t('app.name');
});
</script>

<template>
    <div class="min-h-screen">
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4">
            <div>
                <h1 class="text-xl font-semibold">{{ t('app.name') }}</h1>
                <p class="text-sm text-slate-500">{{ t('app.tagline') }}</p>
            </div>
            <LocaleSwitcher />
        </header>
        <main class="mx-auto max-w-3xl p-6">
            <SystemStatus />
        </main>
    </div>
</template>
