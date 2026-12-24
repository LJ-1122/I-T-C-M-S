<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CircleCheck, CircleDashed, ClipboardCheck, Plus } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import StatusCounts from '@/components/work-orders/StatusCounts.vue';
import WorkOrderSection from '@/components/work-orders/WorkOrderSection.vue';
import { index as jobTypes } from '@/routes/job-types';
import { edit as security } from '@/routes/security';
import { index as staff } from '@/routes/staff';
import { index as teams } from '@/routes/teams';
import { create } from '@/routes/work-orders';
import type { WorkOrderCounts, WorkOrderRow } from '@/types/work-orders';

const props = defineProps<{
    counts: WorkOrderCounts;
    setup: {
        jobTypes: number;
        followUps: number;
        technicians: number;
        teams: number;
        workOrders: number;
    };
    toReview: WorkOrderRow[];
    unassigned: WorkOrderRow[];
    suggestGoogle: boolean;
}>();

const { t } = useI18n();

// In this order, because each step needs the one before it.
const steps = computed(() => [
    {
        key: 'jobTypes',
        href: jobTypes(),
        done: props.setup.jobTypes > 0,
    },
    {
        key: 'staff',
        href: staff(),
        done: props.setup.followUps > 0 && props.setup.technicians > 0,
    },
    { key: 'teams', href: teams(), done: props.setup.teams > 0 },
    { key: 'workOrder', href: create(), done: props.setup.workOrders > 0 },
]);
const isReady = computed(() => steps.value.every((step) => step.done));
const nextStep = computed(() => steps.value.find((step) => !step.done)?.key);
</script>

<template>
    <Head :title="t('adminDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('adminDashboard.eyebrow')"
            :title="t('adminDashboard.title')"
            :subtitle="t('adminDashboard.subtitle')"
        >
            <template v-if="setup.teams > 0 && setup.jobTypes > 0" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus class="size-4" aria-hidden="true" />
                        {{ t('workOrders.add') }}
                    </Link>
                </Button>
            </template>
        </DashboardHeader>

        <Card v-if="!isReady" data-test="setup">
            <CardHeader>
                <CardTitle>{{ t('adminDashboard.setup.title') }}</CardTitle>
                <CardDescription>
                    {{ t('adminDashboard.setup.description') }}
                </CardDescription>
            </CardHeader>
            <CardContent>
                <ol class="divide-y">
                    <li
                        v-for="step in steps"
                        :key="step.key"
                        class="flex flex-wrap items-center gap-3 py-3 first:pt-0 last:pb-0"
                    >
                        <CircleCheck
                            v-if="step.done"
                            class="size-5 shrink-0 text-success"
                            :aria-label="t('adminDashboard.setup.done')"
                        />
                        <CircleDashed
                            v-else
                            class="size-5 shrink-0 text-muted-foreground"
                            aria-hidden="true"
                        />
                        <div class="min-w-0 flex-1">
                            <p
                                class="font-medium"
                                :class="{ 'text-muted-foreground': step.done }"
                            >
                                {{
                                    t(`adminDashboard.setup.${step.key}.title`)
                                }}
                            </p>
                            <p
                                v-if="!step.done"
                                class="text-sm text-muted-foreground"
                            >
                                {{ t(`adminDashboard.setup.${step.key}.hint`) }}
                            </p>
                        </div>
                        <Button
                            v-if="!step.done"
                            size="sm"
                            :variant="
                                step.key === nextStep ? 'default' : 'outline'
                            "
                            as-child
                        >
                            <Link
                                :href="step.href"
                                :data-test="`setup-${step.key}`"
                            >
                                {{ t('adminDashboard.setup.open') }}
                            </Link>
                        </Button>
                    </li>
                </ol>
                <p
                    v-if="suggestGoogle"
                    class="mt-4 border-t pt-4 text-sm text-muted-foreground"
                    data-test="suggest-google"
                >
                    {{ t('adminDashboard.setup.google') }}
                    <TextLink :href="security()">
                        {{ t('adminDashboard.setup.googleLink') }}
                    </TextLink>
                </p>
            </CardContent>
        </Card>

        <template v-if="setup.workOrders > 0">
            <StatusCounts
                :counts="counts"
                :statuses="['new', 'in_progress', 'submitted', 'approved']"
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
