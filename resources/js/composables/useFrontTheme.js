import { computed, ref } from 'vue';

const STORAGE_KEY = 'skdiit-front-theme';

// Light (default) / dark mode of the public site, remembered per browser and separate from the backend's (useTheme)
const saved = () => {
    try {
        return localStorage.getItem(STORAGE_KEY);
    } catch {
        return null; /* storage unavailable: light, for this visit only */
    }
};
const isDark = ref(saved() === 'dark');
// Class for each area that follows the mode; .theme-light also shields it from the backend's .dark on <html>
const themeClass = computed(() => (isDark.value ? 'dark text-neutral-100' : 'theme-light text-ink-950'));

function toggleTheme() {
    isDark.value = !isDark.value;
    try {
        localStorage.setItem(STORAGE_KEY, isDark.value ? 'dark' : 'light');
    } catch {
        /* lasts for this visit only */
    }
}

export function useFrontTheme() {
    return { isDark, themeClass, toggleTheme };
}
