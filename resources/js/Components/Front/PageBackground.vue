<script setup>
import { computed } from 'vue';
import { useFrontTheme } from '@/composables/useFrontTheme';
import { url } from '@/utils/url';

// Full-page picture of the public site in the current mode, with the grid over it (.bg-grid in app.css)
const { isDark } = useFrontTheme();
const picture = computed(() => `url('${url(isDark.value ? '/img/bg/bg-dark-neutral.jpg' : '/img/bg/bg-light-neutral.jpg')}')`);
</script>

<template>
    <Transition name="fade">
        <div :key="picture" class="pointer-events-none fixed inset-0 -z-10 bg-cover bg-top-right bg-no-repeat" :style="{ backgroundImage: picture }" aria-hidden="true">
            <div :class="{ 'bg-grid-dark': isDark }" class="bg-grid absolute inset-0" />
        </div>
    </Transition>
</template>
