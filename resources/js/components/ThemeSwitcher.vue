<script setup lang="ts">
import { Moon, Sun } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/composables/useAppearance';

const { t } = useI18n();
const { updateAppearance } = useAppearance();

// Reads the page itself, because the device can change the theme while the page is open.
function toggleTheme(): void {
    const isDark = document.documentElement.classList.contains('dark');

    updateAppearance(isDark ? 'light' : 'dark');
}
</script>

<template>
    <Button
        type="button"
        variant="ghost"
        size="icon-lg"
        :aria-label="t('appearance.toggle')"
        :title="t('appearance.toggle')"
        data-test="theme-switcher"
        @click="toggleTheme"
    >
        <Moon class="size-5 dark:hidden" />
        <Sun class="hidden size-5 dark:block" />
    </Button>
</template>
