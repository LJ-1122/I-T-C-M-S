<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Badge } from '@/components/ui/badge';

const props = withDefaults(
    defineProps<{
        value: string;
        kind?: 'status' | 'priority' | 'category';
    }>(),
    {
        kind: 'status',
    },
);

const { t } = useI18n();

const label = computed(() => {
    if (props.kind === 'priority') {
        return t(`priorities.${props.value}`);
    }
    if (props.kind === 'category') {
        return t(`categories.${props.value}`);
    }
    return t(`statuses.${props.value}`);
});

const styleClass = computed(() => {
    switch (props.value) {
        case 'approved':
        case 'completed':
        case 'active':
        case 'available':
        case 'verified':
        case 'published':
            return 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-300';
        case 'in_progress':
        case 'dispatched':
        case 'on_site':
        case 'high':
        case 'fiber':
            return 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-800/60 dark:bg-sky-950/50 dark:text-sky-300';
        case 'pending_review':
        case 'pending_clearance':
        case 'pending':
        case 'review':
        case 'on_leave':
        case 'draft':
            return 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/60 dark:bg-amber-950/50 dark:text-amber-300';
        case 'revision_requested':
        case 'rejected':
        case 'critical':
            return 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800/60 dark:bg-rose-950/50 dark:text-rose-300';
        default:
            return 'border-border bg-muted text-muted-foreground';
    }
});
</script>

<template>
    <Badge variant="outline" :class="styleClass">
        {{ label }}
    </Badge>
</template>
