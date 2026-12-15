<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { Card, CardContent } from '@/components/ui/card';

withDefaults(
    defineProps<{
        label: string;
        value: string | number;
        meta?: string;
        icon: LucideIcon;
        tone?: 'default' | 'success' | 'warning' | 'info';
    }>(),
    {
        meta: undefined,
        tone: 'default',
    },
);

const toneClasses: Record<string, string> = {
    default: 'bg-primary/10 text-primary',
    success:
        'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    warning:
        'bg-amber-500/10 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
    info: 'bg-sky-500/10 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
};
</script>

<template>
    <Card class="gap-0 py-0">
        <CardContent class="flex items-start justify-between gap-4 p-5">
            <div class="min-w-0 space-y-1">
                <p class="truncate text-xs font-medium text-muted-foreground">
                    {{ label }}
                </p>
                <p class="text-2xl font-semibold tracking-tight">
                    {{ value }}
                </p>
                <p v-if="meta" class="truncate text-xs text-muted-foreground">
                    {{ meta }}
                </p>
            </div>
            <span
                class="flex size-10 shrink-0 items-center justify-center rounded-lg"
                :class="toneClasses[tone]"
            >
                <component :is="icon" class="size-5" />
            </span>
        </CardContent>
    </Card>
</template>
