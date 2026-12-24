<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import { Card, CardContent } from '@/components/ui/card';

defineProps<{
    icon: LucideIcon;
    title?: string;
    description?: string;
}>();

const { t } = useI18n();
</script>

<template>
    <Card>
        <CardContent
            class="flex flex-col items-center gap-3 py-12 text-center"
            data-test="dashboard-empty-state"
        >
            <span
                class="flex size-12 items-center justify-center rounded-lg bg-primary/10 text-highlight dark:bg-primary/25"
            >
                <component :is="icon" class="size-6" aria-hidden="true" />
            </span>
            <h2 class="text-lg font-semibold">
                {{ title ?? t('common.noDataTitle') }}
            </h2>
            <p class="max-w-md text-sm text-muted-foreground">
                {{ description ?? t('common.noDataDescription') }}
            </p>
            <slot />
        </CardContent>
    </Card>
</template>
