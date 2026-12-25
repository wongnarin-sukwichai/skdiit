<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import PageHeader from '@/Components/Front/PageHeader.vue';
import SubmissionSteps from '@/Components/Front/SubmissionSteps.vue';
import { useI18n } from '@/i18n';
import { useAuthModal } from '@/composables/useAuthModal';

const { t } = useI18n();
const { openRegister } = useAuthModal();
const isGuest = computed(() => !usePage().props.auth.user);
</script>

<template>
    <Head :title="t('nav.submission')" />
    <PageHeader icon="file-arrow-up" :title="t('submission.title')" :lead="t('submission.lead')" />

    <section class="mx-auto max-w-[1600px] px-4 pb-12 sm:px-6 lg:px-8">
        <h2 class="mb-5 text-xl font-semibold text-gold-700 dark:text-gold-400">{{ t('submission.stepsTitle') }}</h2>
        <SubmissionSteps />

        <button
            v-if="isGuest"
            class="front-btn mt-8"
            @click="openRegister"
        >
            <Fa icon="user-plus" /> {{ t('submission.cta') }}
        </button>
    </section>
</template>
