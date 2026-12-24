<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { index } from '@/routes/work-orders';
import type { WorkOrderCounts, WorkOrderStatus } from '@/types/work-orders';

defineProps<{
    counts: WorkOrderCounts;
    statuses: WorkOrderStatus[];
}>();

const { t } = useI18n();
</script>

<template>
    <ul class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <li v-for="status in statuses" :key="status">
            <Link
                :href="index({ query: { status } })"
                class="block h-full rounded-xl border bg-card p-4 shadow-sm transition-colors outline-none hover:bg-accent/50 focus-visible:ring-2 focus-visible:ring-ring"
                :data-test="`count-${status}`"
            >
                <span class="block text-2xl font-semibold tabular-nums">
                    {{ counts[status] }}
                </span>
                <span class="text-sm text-muted-foreground">
                    {{ t(`workOrders.status.${status}`) }}
                </span>
            </Link>
        </li>
    </ul>
</template>
