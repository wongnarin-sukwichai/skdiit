<script setup>
import { useI18n } from '@/i18n';

// "How to submit", on the home page and on /submission
const { t } = useI18n();
</script>

<template>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div v-for="(step, i) in t('submission.steps')" :key="i" class="front-card p-6 transition hover:border-gold-500">
            <span class="front-icon mb-4 font-bold">{{ i + 1 }}</span>
            <h3 class="mb-1 font-semibold">{{ step.title }}</h3>
            <p class="text-sm text-neutral-600 dark:text-neutral-300">{{ step.text }}</p>
        </div>
    </div>
</template>
