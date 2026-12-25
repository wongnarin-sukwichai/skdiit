<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/Components/Front/PageHeader.vue';
import PresentationSchedule from '@/Components/Front/PresentationSchedule.vue';
import { useI18n } from '@/i18n';
import { useSite } from '@/composables/useSite';

const { t, tr, formatDate } = useI18n();

// Admin edits these in Settings › Schedule; dates always show in order
const site = useSite();
const dates = computed(() => [...site.value.dates].sort((a, b) => a.date.localeCompare(b.date)));
</script>

<template>
    <Head :title="t('nav.schedule')" />
    <PageHeader icon="calendar-days" :title="t('schedule.title')" :lead="t('schedule.lead')" />

    <section class="mx-auto grid max-w-[1600px] gap-6 px-4 pb-12 sm:px-6 lg:px-8 lg:grid-cols-[1.2fr_1fr]">
        <ol class="relative space-y-4 border-l-2 border-gold-500/60 pl-6">
            <li v-for="(item, i) in dates" :key="i" class="front-card relative p-4">
                <span class="absolute top-5 -left-[33px] size-4 rounded-full border-4 border-white bg-gold-400 dark:border-ink-950 shadow-[0_0_10px_rgba(255,204,41,.8)]" />
                <p class="text-sm font-semibold text-gold-700 dark:text-gold-400">{{ formatDate(item.date, { day: 'numeric', month: 'long', year: 'numeric' }) }}</p>
                <p>{{ tr(item.label) }}</p>
            </li>
        </ol>

        <!-- The dark accent block, in both modes -->
        <div class="dark h-fit rounded-2xl border border-gold-700/60 bg-linear-to-bl from-gold-950 via-ink-900 to-ink-950 p-6 text-neutral-200 shadow-lg">
            <h2 class="mb-4 flex items-center gap-2 text-xl font-semibold text-gold-400">
                <Fa icon="clock" /> {{ t('schedule.program') }}
            </h2>
            <ul class="divide-y divide-white/10">
                <li v-for="(item, i) in site.program" :key="i" class="flex gap-4 py-3 text-sm">
                    <span class="w-28 shrink-0 font-medium text-gold-300">{{ item.time }}</span>
                    <span class="text-neutral-200">{{ tr(item.label) }}</span>
                </li>
            </ul>
        </div>
    </section>

    <PresentationSchedule />
</template>
