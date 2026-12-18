<script setup lang="ts">
import { Check, Monitor, Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance, type Appearance } from '@/composables/useAppearance';

const props = withDefaults(
    defineProps<{
        compact?: boolean;
        align?: 'start' | 'end';
    }>(),
    {
        compact: false,
        align: 'end',
    },
);

const { t } = useI18n();
const { appearance, resolvedAppearance, updateAppearance } = useAppearance();

const options = computed<
    Array<{ value: Appearance; label: string; icon: typeof Sun }>
>(() => [
    { value: 'light', label: t('appearance.light'), icon: Sun },
    { value: 'dark', label: t('appearance.dark'), icon: Moon },
    { value: 'system', label: t('appearance.system'), icon: Monitor },
]);

const activeIcon = computed(() => {
    if (appearance.value === 'system') {
        return Monitor;
    }

    return resolvedAppearance.value === 'dark' ? Moon : Sun;
});

const activeLabel = computed(() => t(`appearance.${appearance.value}`));
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                type="button"
                variant="outline"
                size="sm"
                :aria-label="t('nav.appearance')"
                data-test="theme-switcher-trigger"
                class="h-8 gap-1.5 px-2.5 text-xs font-medium"
            >
                <component
                    :is="activeIcon"
                    class="size-3.5 shrink-0 opacity-80"
                />
                <span v-if="!props.compact" class="hidden sm:inline">{{
                    activeLabel
                }}</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent :align="props.align" class="min-w-36">
            <DropdownMenuItem
                v-for="option in options"
                :key="option.value"
                :data-test="`theme-option-${option.value}`"
                class="flex cursor-pointer items-center justify-between gap-2"
                @select="updateAppearance(option.value)"
            >
                <span class="flex items-center gap-2">
                    <component :is="option.icon" class="size-3.5 opacity-80" />
                    <span>{{ option.label }}</span>
                </span>
                <Check
                    v-if="appearance === option.value"
                    class="size-3.5 shrink-0 text-current"
                />
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
