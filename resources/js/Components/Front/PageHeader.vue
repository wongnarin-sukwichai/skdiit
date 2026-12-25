<script setup>
import { useSite } from '@/composables/useSite';

const site = useSite();
defineProps({
    icon: { type: String, required: true },
    title: { type: String, required: true },
    lead: { type: String, default: '' },
});
</script>

<template>
    <section class="mx-auto max-w-[1600px] px-4 pt-12 pb-8 sm:px-6 lg:px-8">
        <p class="front-kicker mb-3">{{ site.conference.shortName }}</p>
        <h1 class="flex items-center gap-3 text-3xl font-bold sm:text-4xl">
            <Fa :icon="icon" class="text-gold-600 dark:text-gold-400" />
            {{ title }}
        </h1>
        <p v-if="lead" class="mt-3 max-w-3xl text-neutral-700 dark:text-neutral-300">{{ lead }}</p>
    </section>
</template>
