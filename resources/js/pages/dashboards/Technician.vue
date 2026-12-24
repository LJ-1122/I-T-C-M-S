<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Wrench } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import StatusCounts from '@/components/work-orders/StatusCounts.vue';
import WorkOrderSection from '@/components/work-orders/WorkOrderSection.vue';
import type { WorkOrderCounts, WorkOrderRow } from '@/types/work-orders';

defineProps<{
    counts: WorkOrderCounts;
    returned: WorkOrderRow[];
    inProgress: WorkOrderRow[];
    assigned: WorkOrderRow[];
}>();

const { t } = useI18n();
</script>

<template>
    <Head :title="t('technicianDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('technicianDashboard.eyebrow')"
            :title="t('technicianDashboard.title')"
            :subtitle="t('technicianDashboard.subtitle')"
        />

        <!-- What came back is first: the office is waiting for it. -->
        <WorkOrderSection
            :title="t('technicianDashboard.returned')"
            status="returned"
            :work-orders="returned"
            :total="counts.returned"
        />
        <WorkOrderSection
            :title="t('technicianDashboard.inProgress')"
            status="in_progress"
            :work-orders="inProgress"
            :total="counts.in_progress"
        />
        <WorkOrderSection
            :title="t('technicianDashboard.assigned')"
            status="assigned"
            :work-orders="assigned"
            :total="counts.assigned"
        />
        <DashboardEmptyState
            v-if="!returned.length && !inProgress.length && !assigned.length"
            :icon="Wrench"
            :title="t('technicianDashboard.emptyTitle')"
            :description="t('technicianDashboard.emptyDescription')"
        />
        <StatusCounts
            v-if="counts.submitted || counts.approved"
            :counts="counts"
            :statuses="['submitted', 'approved']"
        />
    </div>
</template>
