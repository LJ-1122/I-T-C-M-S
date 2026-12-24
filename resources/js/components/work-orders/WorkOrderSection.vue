<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import WorkOrderRows from '@/components/work-orders/WorkOrderRows.vue';
import { index } from '@/routes/work-orders';
import type { WorkOrderRow, WorkOrderStatus } from '@/types/work-orders';

/** The first work orders in one status. It hides itself when there are none. */
defineProps<{
    title: string;
    status: WorkOrderStatus;
    workOrders: WorkOrderRow[];
    total: number;
}>();

const { t } = useI18n();
</script>

<template>
    <section v-if="workOrders.length" class="grid gap-3">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-lg font-semibold">{{ title }}</h2>
            <Link
                v-if="total > workOrders.length"
                :href="index({ query: { status } })"
                class="text-sm text-highlight underline underline-offset-4"
            >
                {{ t('workOrders.seeAll', { count: total }) }}
            </Link>
        </div>
        <WorkOrderRows :work-orders="workOrders" />
    </section>
</template>
