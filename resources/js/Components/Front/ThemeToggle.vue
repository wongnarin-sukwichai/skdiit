<script setup>
import { useI18n } from '@/i18n';
import { useFrontTheme } from '@/composables/useFrontTheme';

const { t } = useI18n();
const { isDark, toggleTheme } = useFrontTheme();
</script>

<template>
    <button
        type="button"
        class="grid size-10 shrink-0 place-items-center rounded-lg border border-white/15 text-neutral-200 transition hover:border-gold-400/60 hover:text-gold-400"
        :title="isDark ? t('admin.themeLight') : t('admin.themeDark')"
        :aria-label="isDark ? t('admin.themeLight') : t('admin.themeDark')"
        @click="toggleTheme"
    >
        <Fa :icon="isDark ? 'sun' : 'moon'" />
    </button>
</template>
