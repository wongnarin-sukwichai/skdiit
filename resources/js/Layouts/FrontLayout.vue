<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Logo from '@/Components/Logo.vue';
import LangSwitch from '@/Components/LangSwitch.vue';
import PageBackground from '@/Components/Front/PageBackground.vue';
import ThemeToggle from '@/Components/Front/ThemeToggle.vue';
import FlashToast from '@/Components/FlashToast.vue';
import ImpersonationBanner from '@/Components/ImpersonationBanner.vue';
import LoginModal from '@/Components/Front/LoginModal.vue';
import RegisterModal from '@/Components/Front/RegisterModal.vue';
import MyDetailsModal from '@/Components/Front/MyDetailsModal.vue';
import { useI18n } from '@/i18n';
import { useAuthModal } from '@/composables/useAuthModal';
import { useFrontTheme } from '@/composables/useFrontTheme';
import { stripBase, url } from '@/utils/url';

const page = usePage();
const { t } = useI18n();

const user = computed(() => page.props.auth.user);
const { authModal: modal } = useAuthModal(); // 'login' | 'register' | null
const { isDark, themeClass } = useFrontTheme();
const mobileOpen = ref(false);
const userMenuOpen = ref(false);

// An item with a link in Settings › Website content › Menu (site.menu) opens that site in a new tab instead of
// our page; the page itself stays reachable by its URL.
const navItems = computed(() => [
    { href: '/', key: 'home' },
    { href: '/schedule', key: 'schedule' },
    { href: '/submission', key: 'submission' },
    { href: '/important', key: 'important' },
    { href: '/contact', key: 'contact' },
].map((item) => ({ ...item, external: page.props.site.menu?.[item.key] || null })));
const linkAttrs = (item) => (item.external
    ? { href: item.external, target: '_blank', rel: 'noopener' }
    : { href: url(item.href) });

// Submission is a section of the home page (id="submission"): scroll to it, from any page. /submission redirects to /#submission.
function onNavClick(event, item) {
    if (item.external || item.key !== 'submission' || event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    event.stopImmediatePropagation(); // no visit to /submission
    const wait = mobileOpen.value ? 300 : 0; // let the mobile menu close first, it pushes the page down
    mobileOpen.value = false;
    if (document.getElementById('submission')) setTimeout(scrollToSubmission, wait);
    else router.visit('/', { onSuccess: () => scrollToSubmission() });
}
// The page fades in, so its section may take a moment to appear
function scrollToSubmission(tries = 30) {
    const section = document.getElementById('submission');
    if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    else if (tries) setTimeout(() => scrollToSubmission(tries - 1), 100);
}
// Opened by a link to the section: it is not on the page yet when the browser looks for it
onMounted(() => window.location.hash === '#submission' && scrollToSubmission());

// A registrant whose last conference year is earlier than the current one
const joinYear = computed(() => {
    const user = page.props.auth.user;
    return user?.role === 'user' && !page.props.impersonation && (user.registered_year ?? 0) < page.props.site.year;
});
const path = computed(() => stripBase(page.url.split('?')[0]));
const isActive = (href) => (href === '/' ? path.value === '/' : path.value.startsWith(href));

// Close menus whenever the page changes
watch(() => page.url, () => {
    mobileOpen.value = false;
    userMenuOpen.value = false;
});

// /login and /register (also where protected pages send guests) open their modal on top of the home page
watch(() => page.props.authModal, (value) => {
    if (value && !user.value) modal.value = value;
}, { immediate: true });

// On /login or /register, keep the URL in step with the modal; closing it goes back to /
function setModal(value) {
    modal.value = value;
    if (['/login', '/register'].includes(stripBase(window.location.pathname))) {
        router.visit(value ? `/${value}` : '/', { replace: true, preserveState: true, preserveScroll: true });
    }
}
const myDetailsOpen = ref(false);
function openMyDetails() {
    userMenuOpen.value = false;
    mobileOpen.value = false;
    myDetailsOpen.value = true;
}
function logout() {
    router.post('/logout');
}
</script>

<template>
    <!-- Light (default) and dark mode: the header is dark in both; each area below it carries themeClass -->
    <div :class="isDark ? 'bg-ink-950' : 'bg-paper-50'" class="relative isolate flex min-h-screen flex-col">
        <PageBackground />
        <header class="dark sticky top-0 z-40 border-b border-white/10 bg-ink-950/95 text-neutral-100 backdrop-blur">
            <div class="mx-auto flex max-w-[1600px] items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <Link :href="$url('/')" class="shrink-0" aria-label="SKDIIT home">
                    <Logo />
                </Link>

                <nav class="ml-auto hidden items-center lg:flex xl:gap-1">
                    <component
                        :is="item.external ? 'a' : Link"
                        v-bind="linkAttrs(item)"
                        v-for="item in navItems"
                        :key="item.key"
                        @click.capture="onNavClick($event, item)"
                        :class="!item.external && isActive(item.href) ? 'text-gold-400' : 'text-neutral-200 hover:text-gold-300'"
                        class="relative px-2 py-2 text-[0.95rem] transition xl:px-3"
                    >
                        {{ t(`nav.${item.key}`) }}
                        <span
                            :class="!item.external && isActive(item.href) ? 'opacity-100' : 'opacity-0'"
                            class="absolute inset-x-2 -bottom-3.25 h-0.5 bg-gold-400 shadow-[0_0_10px_rgba(255,204,41,.9)] transition-opacity"
                        />
                    </component>
                </nav>

                <div class="ml-auto flex items-center gap-2 lg:ml-4">
                    <LangSwitch class="hidden sm:inline-flex" />
                    <ThemeToggle />

                    <Transition name="fade" mode="out-in">
                        <div v-if="!user" key="guest" class="hidden items-center gap-2 sm:flex">
                            <button
                                class="flex items-center gap-2 rounded-lg border border-gold-400/70 px-4 py-2 text-sm text-white transition hover:bg-gold-400/10"
                                @click="modal = 'login'"
                            >
                                <Fa :icon="['far', 'user']" />
                                {{ t('auth.login') }}
                            </button>
                            <button
                                class="flex items-center gap-2 rounded-lg bg-gold-400 px-4 py-2 text-sm font-semibold text-black transition hover:bg-gold-300"
                                @click="modal = 'register'"
                            >
                                <Fa icon="user-plus" />
                                {{ t('auth.register') }}
                            </button>
                        </div>

                        <div v-else key="user" class="relative hidden sm:block">
                            <button
                                class="flex items-center gap-2 rounded-lg border border-white/15 px-3 py-2 text-sm transition hover:border-gold-400/60"
                                @click="userMenuOpen = !userMenuOpen"
                            >
                                <span class="grid size-7 place-items-center rounded-full bg-gold-400/15 text-gold-400"><Fa icon="user" class="text-xs" /></span>
                                <span class="max-w-36 truncate">{{ user.name }}</span>
                                <Fa icon="chevron-down" class="text-xs text-neutral-400" />
                            </button>
                            <Transition name="fade">
                                <div v-if="userMenuOpen" class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-white/10 bg-ink-900 py-1 shadow-xl">
                                    <Link v-if="page.props.auth.modules.length" :href="$url('/admin')" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-white/5">
                                        <Fa icon="gauge" class="text-gold-400" /> {{ t('auth.backend') }}
                                    </Link>
                                    <button class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm hover:bg-white/5" @click="openMyDetails">
                                        <Fa icon="user" class="text-gold-400" /> {{ t('auth.myDetails') }}
                                    </button>
                                    <button class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm hover:bg-white/5" @click="logout">
                                        <Fa icon="arrow-right-from-bracket" class="text-gold-400" /> {{ t('auth.logout') }}
                                    </button>
                                </div>
                            </Transition>
                        </div>
                    </Transition>

                    <button
                        class="grid size-10 place-items-center rounded-lg border border-white/15 lg:hidden"
                        :aria-label="t('nav.menu')"
                        :aria-expanded="mobileOpen"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <Fa :icon="mobileOpen ? 'xmark' : 'bars'" />
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <Transition name="fade">
                <div v-if="mobileOpen" class="border-t border-white/10 px-4 pb-4 lg:hidden">
                    <nav class="flex flex-col py-2">
                        <component
                            :is="item.external ? 'a' : Link"
                            v-bind="linkAttrs(item)"
                            v-for="item in navItems"
                            :key="item.key"
                            @click.capture="onNavClick($event, item)"
                            :class="!item.external && isActive(item.href) ? 'text-gold-400' : 'text-neutral-200'"
                            class="py-2.5"
                        >
                            {{ t(`nav.${item.key}`) }}
                        </component>
                    </nav>
                    <div class="flex flex-wrap items-center gap-2 border-t border-white/10 pt-4">
                        <LangSwitch />
                        <template v-if="!user">
                            <button class="rounded-lg border border-gold-400/70 px-4 py-2 text-sm" @click="modal = 'login'">{{ t('auth.login') }}</button>
                            <button class="rounded-lg bg-gold-400 px-4 py-2 text-sm font-semibold text-black" @click="modal = 'register'">{{ t('auth.register') }}</button>
                        </template>
                        <template v-else>
                            <Link v-if="page.props.auth.modules.length" :href="$url('/admin')" class="rounded-lg border border-white/15 px-4 py-2 text-sm">{{ t('auth.backend') }}</Link>
                            <button class="rounded-lg border border-white/15 px-4 py-2 text-sm" @click="openMyDetails">{{ t('auth.myDetails') }}</button>
                            <button class="rounded-lg border border-white/15 px-4 py-2 text-sm" @click="logout">{{ t('auth.logout') }}</button>
                        </template>
                    </div>
                </div>
            </Transition>
        </header>

        <!-- Signed up in an earlier conference year: join this one -->
        <div v-if="joinYear && page.props.registration?.state === 'open'" :class="themeClass" class="border-b border-gold-500/40 bg-gold-400/20">
            <div class="mx-auto flex max-w-[1600px] flex-wrap items-center gap-3 px-4 py-3 text-sm sm:px-6 lg:px-8">
                <Fa icon="calendar-days" class="text-gold-700 dark:text-gold-400" />
                <span class="flex-1">{{ t('auth.joinYear', { name: page.props.site.conference.shortName }) }}</span>
                <button class="rounded-lg bg-gold-400 px-4 py-2 font-semibold text-black transition hover:bg-gold-300" @click="router.post('/join-year', {}, { preserveScroll: true })">{{ t('auth.joinYearButton') }}</button>
            </div>
        </div>

        <main :class="themeClass" class="flex-1">
            <Transition name="fade" mode="out-in">
                <div :key="page.component">
                    <slot />
                </div>
            </Transition>
        </main>

        <footer :class="isDark ? 'text-neutral-400' : 'text-neutral-600'" class="mx-auto flex w-full max-w-[1600px] items-center gap-4 px-4 py-6 text-sm sm:px-6 lg:px-8">
            <span class="glow-line flex-1" />
            <span class="text-center">
                {{ t('brand.credit') }}
                <Link :href="$url('/privacy')" class="ml-2 whitespace-nowrap underline hover:text-gold-500">{{ t('privacy.title') }}</Link>
            </span>
            <span class="glow-line flex-1" />
        </footer>

        <LoginModal :show="modal === 'login'" @close="setModal(null)" @switch="setModal('register')" />
        <RegisterModal :show="modal === 'register'" @close="setModal(null)" @switch="setModal('login')" />
        <MyDetailsModal :show="myDetailsOpen" @close="myDetailsOpen = false" />
        <FlashToast :class="themeClass" />
        <ImpersonationBanner />
    </div>
</template>
