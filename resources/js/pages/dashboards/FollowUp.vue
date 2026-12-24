<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ClipboardCheck, Plus, UsersRound } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Button } from '@/components/ui/button';
import StatusCounts from '@/components/work-orders/StatusCounts.vue';
import WorkOrderSection from '@/components/work-orders/WorkOrderSection.vue';
import { create } from '@/routes/work-orders';
import type { WorkOrderCounts, WorkOrderRow } from '@/types/work-orders';

defineProps<{
    team: string | null;
    canCreate: boolean;
    counts: WorkOrderCounts;
    toReview: WorkOrderRow[];
    unassigned: WorkOrderRow[];
}>();

const { t } = useI18n();
</script>

<template>
    <Head :title="t('followUpDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="team ?? t('followUpDashboard.eyebrow')"
            :title="t('followUpDashboard.title')"
            :subtitle="t('followUpDashboard.subtitle')"
        >
            <template v-if="canCreate" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus class="size-4" aria-hidden="true" />
                        {{ t('workOrders.add') }}
                    </Link>
                </Button>
            </template>
        </DashboardHeader>

        <DashboardEmptyState
            v-if="!team"
            :icon="UsersRound"
            :title="t('followUpDashboard.noTeamTitle')"
            :description="t('followUpDashboard.noTeamDescription')"
        />
        <template v-else>
            <StatusCounts
                :counts="counts"
                :statuses="['new', 'assigned', 'in_progress', 'submitted']"
            />
            <WorkOrderSection
                :title="t('workOrders.toReview')"
                status="submitted"
                :work-orders="toReview"
                :total="counts.submitted"
            />
            <WorkOrderSection
                :title="t('workOrders.unassigned')"
                status="new"
                :work-orders="unassigned"
                :total="counts.new"
            />
            <DashboardEmptyState
                v-if="!toReview.length && !unassigned.length"
                :icon="ClipboardCheck"
                :title="t('workOrders.nothingWaiting')"
                :description="t('workOrders.nothingWaitingHint')"
            />
        </template>
    </div>
</template>
