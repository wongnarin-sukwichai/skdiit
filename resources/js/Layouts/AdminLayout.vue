<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Logo from '@/Components/Logo.vue';
import LangSwitch from '@/Components/LangSwitch.vue';
import FlashToast from '@/Components/FlashToast.vue';
import ImpersonationBanner from '@/Components/ImpersonationBanner.vue';
import NotificationBell from '@/Components/Admin/NotificationBell.vue';
import EditorTimeline from '@/Components/Admin/Journey/EditorTimeline.vue';
import { useI18n } from '@/i18n';
import { useTheme } from '@/composables/useTheme';
import { useModules } from '@/composables/useModules';
import { stripBase } from '@/utils/url';

const page = usePage();
const { t } = useI18n();
const { isDark, toggleTheme } = useTheme();

const user = computed(() => page.props.auth.user);
const sidebarOpen = ref(false);
const userMenuOpen = ref(false);
const bellOpen = ref(false);
// Only one header dropdown open at a time
watch(bellOpen, (open) => open && (userMenuOpen.value = false));
watch(userMenuOpen, (open) => open && (bellOpen.value = false));

// Sidebar shows only the modules this user's role can open (config/modules.php)
const { modules } = useModules();
// Consecutive modules with the same `group` sit under one heading
const menuGroups = computed(() => modules.value.reduce((groups, item) => {
    const last = groups.at(-1);
    last?.key === item.group ? last.items.push(item) : groups.push({ key: item.group, items: [item] });
    return groups;
}, []));

const path = computed(() => stripBase(page.url.split('?')[0]));
const isActive = (href) => (href === '/admin' ? path.value === '/admin' : path.value.startsWith(href));

watch(() => page.url, () => {
    sidebarOpen.value = false;
    userMenuOpen.value = false;
    bellOpen.value = false;
});

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div :class="{ 'admin-light': !isDark }" class="admin-bg min-h-screen bg-neutral-100 text-neutral-800 transition-colors duration-300 dark:bg-ink-950 dark:text-neutral-100 print:bg-white print:text-black">
        <!-- Same grid as the public site; strength in app.css (.bg-grid-admin, .bg-grid-dark) -->
        <div :class="isDark ? 'bg-grid-dark' : 'bg-grid-admin'" class="bg-grid pointer-events-none fixed inset-0 print:hidden" aria-hidden="true" />
        <!-- Headbar: black in both themes, as in the design -->
        <header class="dark sticky top-0 z-40 print:hidden flex h-20 items-center gap-3 border-b border-gold-400/20 bg-ink-950 px-4 text-neutral-100 sm:px-6">
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="gold-streaks absolute inset-y-0 right-0 w-2/3 opacity-30" />
            </div>

            <button
                class="relative grid size-10 place-items-center rounded-lg border border-white/15 lg:hidden"
                :aria-label="t('nav.menu')"
                @click="sidebarOpen = !sidebarOpen"
            >
                <Fa :icon="sidebarOpen ? 'xmark' : 'bars'" />
            </button>
            <Link :href="$url('/admin')" class="relative">
                <Logo tagline class="hidden sm:inline-flex" />
                <Logo class="sm:hidden" />
            </Link>

            <div class="relative ml-auto flex items-center gap-2 sm:gap-3">
                <Link
                    :href="$url('/')"
                    class="flex items-center gap-2 rounded-lg border border-gold-400/60 px-3 py-2 text-sm text-gold-300 transition hover:bg-gold-400 hover:text-black"
                    :title="t('admin.backHome')"
                >
                    <Fa icon="house" />
                    <span class="hidden md:inline">{{ t('admin.backHome') }}</span>
                </Link>

                <LangSwitch class="hidden sm:inline-flex" />

                <button
                    class="grid size-10 place-items-center rounded-lg border border-white/15 transition hover:border-gold-400 hover:text-gold-400"
                    :title="isDark ? t('admin.themeLight') : t('admin.themeDark')"
                    :aria-label="isDark ? t('admin.themeLight') : t('admin.themeDark')"
                    @click="toggleTheme"
                >
                    <Transition name="fade" mode="out-in">
                        <Fa :key="isDark ? 'sun' : 'moon'" :icon="isDark ? 'sun' : 'moon'" />
                    </Transition>
                </button>

                <NotificationBell v-model:open="bellOpen" :all-href="modules.some((m) => m.key === 'notifications') ? '/admin/notifications' : '/admin'" />

                <span class="hidden h-10 w-px bg-gold-400/40 sm:block" />

                <div class="relative">
                    <button class="flex items-center gap-3" @click="userMenuOpen = !userMenuOpen">
                        <span class="grid size-11 place-items-center rounded-full border-2 border-gold-400 text-gold-400">
                            <Fa icon="user" />
                        </span>
                        <span class="hidden text-left leading-tight md:block">
                            <span class="block max-w-40 truncate font-medium">{{ user.name }}</span>
                            <span class="text-sm text-neutral-400">{{ t(`admin.role.${user.accessRole}`) }}</span>
                        </span>
                        <Fa icon="chevron-down" class="hidden text-xs text-neutral-400 md:block" />
                    </button>
                    <Transition name="fade">
                        <div v-if="userMenuOpen" class="absolute right-0 mt-3 w-56 overflow-hidden rounded-xl border border-neutral-200 bg-white py-1 text-neutral-800 shadow-xl dark:border-white/10 dark:bg-ink-900 dark:text-neutral-100">
                            <p class="truncate border-b border-neutral-200 px-4 py-2.5 text-xs text-neutral-500 dark:border-white/10">{{ user.email }}</p>
                            <LangSwitch class="mx-4 my-2 sm:hidden" />
                            <button class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm hover:bg-neutral-100 dark:hover:bg-white/5" @click="logout">
                                <Fa icon="arrow-right-from-bracket" class="text-gold-500" /> {{ t('auth.logout') }}
                            </button>
                        </div>
                    </Transition>
                </div>
            </div>
        </header>

        <!-- Mobile sidebar backdrop -->
        <Transition name="fade">
            <div v-if="sidebarOpen" class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="sidebarOpen = false" />
        </Transition>

        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed top-20 bottom-0 left-0 z-30 flex w-72 print:hidden flex-col border-r border-neutral-200 bg-white transition-transform duration-300 lg:w-80 dark:border-white/10 dark:bg-ink-900"
        >
            <nav class="flex-1 overflow-y-auto p-3">
                <div v-for="group in menuGroups" :key="group.key" class="mb-3 space-y-1">
                    <p class="px-4 pt-2 pb-1 text-xs font-semibold tracking-wider text-neutral-400 uppercase dark:text-neutral-500">
                        {{ t(`admin.menuGroup.${group.key}`) }}
                    </p>
                    <Link
                        v-for="item in group.items"
                        :key="item.key"
                        :href="$url(item.href)"
                        :class="isActive(item.href)
                            ? 'bg-linear-to-r from-gold-400 to-gold-300 font-semibold text-black shadow-[0_0_20px_rgba(255,205,34,.25)]'
                            : 'text-neutral-700 hover:bg-neutral-100 dark:text-neutral-200 dark:hover:bg-white/5'"
                        class="flex items-center gap-3 rounded-lg px-4 py-2.5 transition"
                    >
                        <Fa :icon="item.icon" class="w-5 shrink-0 text-lg" :class="isActive(item.href) ? '' : 'text-neutral-500 dark:text-neutral-400'" />
                        {{ t(`admin.menu.${item.key}`) }}
                    </Link>
                </div>

                <hr class="mx-3 my-4 border-neutral-200 dark:border-white/10">

                <Link :href="$url('/')" class="flex items-center gap-3 rounded-lg px-4 py-3 text-neutral-700 transition hover:bg-neutral-100 dark:text-neutral-200 dark:hover:bg-white/5">
                    <Fa icon="arrow-up-right-from-square" class="w-5 text-lg text-neutral-500 dark:text-neutral-400" />
                    {{ t('admin.menu.website') }}
                </Link>
            </nav>
            <p class="border-t border-neutral-200 p-5 text-xs text-neutral-500 dark:border-white/10 dark:text-neutral-400">
                {{ t('brand.creditShort') }}
            </p>
        </aside>

        <main class="relative p-4 sm:p-6 lg:ml-80 print:m-0 print:p-0">
            <!-- The system is closed to everyone but admin (Settings › ปิดระบบ) -->
            <Link v-if="page.props.siteClosed" :href="$url('/admin/settings?tab=closure')" class="mb-4 flex items-center gap-3 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800 print:hidden dark:border-red-500/40 dark:bg-red-500/10 dark:text-red-200">
                <Fa icon="power-off" /> <span class="flex-1">{{ t('admin.closure.banner') }}</span> <Fa icon="chevron-right" class="text-xs" />
            </Link>
            <!-- Not on the home page, which shows the same stages in full (EditorTimelineCard) -->
            <Transition name="fade">
                <EditorTimeline v-if="page.props.editorStages && page.component !== 'Admin/Dashboard'" :data="page.props.editorStages" class="mb-4 print:hidden" />
            </Transition>
            <Transition name="fade" mode="out-in">
                <!-- Fade on a new page only: filters, tabs, views and pagination change the query, and the page fades its own list -->
                <div :key="path">
                    <slot />
                </div>
            </Transition>
        </main>

        <FlashToast class="print:hidden" />
        <ImpersonationBanner class="print:hidden" />
    </div>
</template>
