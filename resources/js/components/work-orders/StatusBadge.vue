<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { Badge } from '@/components/ui/badge';
import type { WorkOrderStatus } from '@/types/work-orders';

defineProps<{
    status: WorkOrderStatus;
}>();

const { t } = useI18n();

const colors: Record<WorkOrderStatus, string> = {
    new: 'bg-slate-200 text-slate-900 dark:bg-slate-700 dark:text-slate-100',
    assigned: 'bg-sky-100 text-sky-900 dark:bg-sky-900 dark:text-sky-100',
    in_progress:
        'bg-amber-100 text-amber-900 dark:bg-amber-900 dark:text-amber-100',
    submitted:
        'bg-violet-100 text-violet-900 dark:bg-violet-900 dark:text-violet-100',
    returned: 'bg-red-100 text-red-900 dark:bg-red-900 dark:text-red-100',
    approved:
        'bg-emerald-100 text-emerald-900 dark:bg-emerald-900 dark:text-emerald-100',
    cancelled: 'bg-muted text-muted-foreground line-through',
};
</script>

<template>
    <Badge
        variant="outline"
        class="border-transparent"
        :class="colors[status]"
        :data-status="status"
    >
        {{ t(`workOrders.status.${status}`) }}
    </Badge>
</template>
