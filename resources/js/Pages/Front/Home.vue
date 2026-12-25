<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import SubmissionSteps from '@/Components/Front/SubmissionSteps.vue';
import Pagination from '@/Components/Pagination.vue';
import { useI18n } from '@/i18n';
import { useRegistrantTable } from '@/composables/useRegistrantTable';
import { useAuthModal } from '@/composables/useAuthModal';
import { useSite } from '@/composables/useSite';
import { useAffiliations } from '@/composables/useAffiliations';

// This year's registrants, newest first (User::publicRegistrants)
const props = defineProps({
    registrants: { type: Array, default: () => [] },
});

const { t, tr, formatDate, formatNumber } = useI18n();
const { openLogin, openRegister } = useAuthModal();
const user = computed(() => usePage().props.auth.user);
// Conference information and the headline (Settings)
const site = useSite();
const conference = computed(() => site.value.conference);
const { affiliationOf } = useAffiliations();
// "27–28 January 2027" when the conference runs several days in one month, both dates in full otherwise
const conferenceDays = computed(() => {
    const { date, endDate } = conference.value;
    const long = { day: 'numeric', month: 'long', year: 'numeric' };
    if (!endDate || endDate === date) return formatDate(date, long);
    const sameMonth = date.slice(0, 7) === endDate.slice(0, 7);
    return `${formatDate(date, sameMonth ? { day: 'numeric' } : long)} – ${formatDate(endDate, long)}`;
});
const { form, perPage, page, total, lastPage, rows, search, reset } = useRegistrantTable(computed(() => props.registrants), { affiliationText: affiliationOf });
</script>

<template>
    <Head :title="t('nav.home')" />

    <!-- Hero -->
    <section class="mx-auto max-w-[1600px] px-4 pt-12 pb-12 sm:px-6 lg:px-8">
        <p class="front-kicker">{{ t('hero.kicker', { name: conference.shortName }) }}</p>
        <h1 class="mt-4 max-w-4xl text-3xl leading-tight font-bold sm:text-5xl">{{ tr(site.home.title) }}</h1>
        <p class="mt-3 text-lg text-neutral-600 dark:text-neutral-300 sm:text-xl">{{ tr(conference.fullName) }}</p>
        <ul class="mt-6 flex flex-wrap gap-3 text-sm">
            <li class="flex items-center gap-2 rounded-full border border-gold-300/70 bg-white dark:border-gold-400/30 dark:bg-ink-900 px-4 py-2"><Fa icon="calendar-days" class="text-gold-700 dark:text-gold-400" />{{ conferenceDays }}</li>
            <li class="flex items-center gap-2 rounded-full border border-gold-300/70 bg-white dark:border-gold-400/30 dark:bg-ink-900 px-4 py-2"><Fa icon="location-dot" class="text-gold-700 dark:text-gold-400" />{{ tr(conference.venue) }}</li>
            <li class="flex items-center gap-2 rounded-full border border-gold-300/70 bg-white dark:border-gold-400/30 dark:bg-ink-900 px-4 py-2"><Fa :icon="['far', 'file-lines']" class="text-gold-700 dark:text-gold-400" />{{ t('hero.online') }}</li>
        </ul>
        <div v-if="!user" class="mt-7 flex flex-wrap gap-3">
            <button type="button" class="front-btn" @click="openRegister"><Fa icon="user-plus" /> {{ t('auth.register') }}</button>
            <button type="button" class="front-btn-alt" @click="openLogin"><Fa :icon="['far', 'user']" /> {{ t('auth.login') }}</button>
        </div>
    </section>

    <!-- Registrant list -->
    <section class="mx-auto max-w-[1600px] px-4 pb-14 sm:px-6 lg:px-8">
        <div class="front-card p-4 sm:p-6">
            <div class="mb-5 flex flex-col gap-4 xl:flex-row xl:items-center">
                <div class="flex items-center gap-4 xl:mr-auto">
                    <span class="front-icon"><Fa icon="users" /></span>
                    <div>
                        <h2 class="text-2xl font-bold">{{ t('registrants.title') }}</h2>
                        <p class="text-sm text-neutral-600 dark:text-neutral-300">{{ t('registrants.subtitle') }}</p>
                    </div>
                </div>
                <form class="grid gap-3 sm:grid-cols-2 xl:flex" @submit.prevent="search">
                    <label class="relative">
                        <Fa icon="magnifying-glass" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-neutral-500 dark:text-neutral-400" />
                        <input v-model="form.name" :placeholder="t('registrants.searchName')" class="front-input">
                    </label>
                    <label class="relative">
                        <Fa icon="building-columns" class="absolute top-1/2 left-3.5 -translate-y-1/2 text-neutral-500 dark:text-neutral-400" />
                        <input v-model="form.affiliation" :placeholder="t('registrants.searchAffiliation')" class="front-input">
                    </label>
                    <button type="submit" class="front-btn"><Fa icon="magnifying-glass" /> {{ t('registrants.search') }}</button>
                    <button type="button" class="front-btn-alt" @click="reset"><Fa icon="arrow-rotate-right" /> {{ t('registrants.reset') }}</button>
                </form>
            </div>

            <div class="overflow-x-auto rounded-xl border border-paper-300 dark:border-white/10">
                <table class="w-full min-w-[760px] text-sm">
                    <thead class="bg-ink-950 text-left dark:bg-gold-950 text-gold-400">
                        <tr>
                            <th v-for="key in ['no', 'name', 'affiliation', 'registeredAt']" :key="key" class="px-4 py-3 font-semibold">{{ t(`registrants.${key}`) }}</th>
                        </tr>
                    </thead>
                    <Transition name="fade" mode="out-in">
                        <tbody :key="`${page}-${perPage}-${total}`" class="divide-y divide-paper-200 dark:divide-white/5">
                            <tr v-for="row in rows" :key="row.id" class="transition even:bg-paper-100 hover:bg-gold-50 dark:even:bg-white/3 dark:hover:bg-gold-400/10">
                                <td class="px-4 py-2.5 text-neutral-500 dark:text-neutral-400">{{ row.no }}</td>
                                <td class="px-4 py-2.5 font-medium whitespace-nowrap">{{ row.name }}</td>
                                <td class="px-4 py-2.5 text-neutral-700 dark:text-neutral-200">{{ affiliationOf(row) }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap text-neutral-600 dark:text-neutral-300">{{ formatDate(row.registeredAt) }}</td>
                            </tr>
                            <tr v-if="!rows.length">
                                <td colspan="4" class="px-4 py-12 text-center text-neutral-500 dark:text-neutral-400">{{ t('registrants.empty') }}</td>
                            </tr>
                        </tbody>
                    </Transition>
                </table>
            </div>

            <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
                <div class="flex items-center gap-3 text-sm text-neutral-600 dark:text-neutral-300">
                    {{ t('registrants.show') }}
                    <select v-model.number="perPage" class="rounded-md border border-paper-400 bg-white dark:border-white/15 dark:bg-ink-800 px-3 py-1.5 text-ink-950 dark:text-white outline-none focus:border-gold-500">
                        <option v-for="n in [10, 25, 50]" :key="n" :value="n">{{ n }}</option>
                    </select>
                    {{ t('registrants.ofTotal', { total: formatNumber(total) }) }}
                </div>
                <Pagination v-model="page" :last-page="lastPage" />
            </div>
        </div>
    </section>

    <!-- How to submit: the Submission menu scrolls here (FrontLayout) -->
    <section id="submission" class="scroll-mt-24 mx-auto max-w-[1600px] px-4 pb-14 sm:px-6 lg:px-8">
        <p class="front-kicker">{{ t('submission.stepsTitle') }}</p>
        <h2 class="mt-3 mb-6 text-3xl font-bold">{{ t('submission.title') }}</h2>
        <SubmissionSteps />
    </section>
</template>
