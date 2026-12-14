<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { useI18n } from 'vue-i18n';

interface Health {
    status: 'ok' | 'fail';
    release: string;
    checks: Record<'database' | 'cache', 'ok' | 'fail'>;
}

const { t } = useI18n();
const health = ref<Health | null>(null);
const state = ref<'loading' | 'loaded' | 'unreachable'>('loading');

onMounted(async () => {
    try {
        // The endpoint answers 503 with the same body when a check fails.
        const response = await fetch('/api/v1/health', { headers: { Accept: 'application/json' } });
        health.value = (await response.json()) as Health;
        state.value = 'loaded';
    } catch {
        state.value = 'unreachable';
    }
});
</script>

<template>
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold">{{ t('system.status.title') }}</h2>

        <p v-if="state === 'loading'" class="mt-3 text-slate-500">{{ t('system.status.checking') }}</p>
        <p v-else-if="state === 'unreachable' || !health" class="mt-3 font-medium text-red-700">
            {{ t('system.status.unreachable') }}
        </p>
        <template v-else>
            <p class="mt-3 font-medium" :class="health.status === 'ok' ? 'text-emerald-700' : 'text-red-700'">
                {{ health.status === 'ok' ? t('system.status.ok') : t('system.status.fail') }}
            </p>
            <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                <template v-for="(result, name) in health.checks" :key="name">
                    <dt class="text-slate-500">{{ t(`system.status.${name}`) }}</dt>
                    <dd :class="result === 'ok' ? 'text-emerald-700' : 'text-red-700'">
                        {{ t(`system.status.check_${result}`) }}
                    </dd>
                </template>
                <dt class="text-slate-500">{{ t('system.status.release') }}</dt>
                <dd class="font-mono">{{ health.release }}</dd>
            </dl>
        </template>
    </section>
</template>
