<script setup>
import { useSite } from '@/composables/useSite';

const site = useSite();
defineProps({
    tagline: { type: Boolean, default: false },
});
</script>

<template>
    <!-- Official SKDIIT logo (public/img/logo.png, transparent, 690x144); yellow, so it belongs on dark areas -->
    <span class="inline-flex flex-col items-start gap-1.5 leading-none">
        <img :src="$url('/img/logo.png')" alt="SKDIIT" width="690" height="144" class="h-7 w-auto max-w-none sm:h-9">
        <span v-if="tagline" class="text-[0.6rem] font-medium tracking-[0.2em] text-neutral-300 uppercase">
            {{ site?.conference.shortName }} Academic Conference
        </span>
    </span>
</template>
