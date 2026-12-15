<script setup lang="ts">
import { Check, Globe } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useLocale } from '@/composables/useLocale';
import type { SupportedLocale } from '@/i18n';
import { cn } from '@/lib/utils';

type Props = {
    tone?: 'auto' | 'light';
    align?: 'start' | 'end';
    compact?: boolean;
    class?: string;
};

const props = withDefaults(defineProps<Props>(), {
    tone: 'auto',
    align: 'end',
    compact: false,
    class: undefined,
});

const { t } = useI18n();
const { locale, supportedLocales, isSwitching, setLocale } = useLocale();

const localeOptions = computed<
    Array<{ code: SupportedLocale; label: string; shortLabel: string }>
>(() =>
    supportedLocales.value.map((code) => ({
        code,
        label: t(`common.languages.${code}`),
        shortLabel: code.toUpperCase(),
    })),
);

const activeLabel = computed(() =>
    props.compact
        ? locale.value.toUpperCase()
        : t(`common.languages.${locale.value}`),
);
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                type="button"
                variant="outline"
                size="sm"
                :disabled="isSwitching"
                :aria-label="t('common.switchLanguage')"
                data-test="language-switcher-trigger"
                :class="
                    cn(
                        'h-8 gap-1.5 px-2.5 text-xs font-medium',
                        props.tone === 'light' &&
                            'border-slate-200 bg-white text-slate-700 shadow-xs hover:bg-slate-50 hover:text-slate-900',
                        props.class,
                    )
                "
            >
                <Globe class="size-3.5 shrink-0 opacity-80" />
                <span>{{ activeLabel }}</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent
            :align="props.align"
            :class="
                cn(
                    'min-w-36',
                    props.tone === 'light' &&
                        'border-slate-200 bg-white text-slate-900 shadow-md',
                )
            "
        >
            <DropdownMenuItem
                v-for="option in localeOptions"
                :key="option.code"
                :data-test="`language-option-${option.code}`"
                :class="
                    cn(
                        'flex cursor-pointer items-center justify-between gap-2',
                        props.tone === 'light' &&
                            'text-slate-700 focus:bg-slate-100 focus:text-slate-900',
                    )
                "
                @select="setLocale(option.code)"
            >
                <span>{{ option.label }}</span>
                <Check
                    v-if="locale === option.code"
                    class="size-3.5 shrink-0 text-current"
                />
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
