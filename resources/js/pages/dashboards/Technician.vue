<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    CircleAlert,
    Clock,
    ClipboardList,
    Hammer,
    Undo2,
    Wrench,
} from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import WorkOrderSection from '@/components/work-orders/WorkOrderSection.vue';
import { useDates } from '@/composables/useDates';
import { index as workOrders } from '@/routes/work-orders';
import type { WorkOrderCounts, WorkOrderRow } from '@/types/work-orders';

const props = defineProps<{
    counts: WorkOrderCounts;
    returned: WorkOrderRow[];
    inProgress: WorkOrderRow[];
    assigned: WorkOrderRow[];
}>();

const { t } = useI18n();
const { date } = useDates();
const page = usePage();

const firstName = computed(
    () => (page.props.auth.user?.name ?? '').split(' ')[0],
);
const today = date(new Date().toISOString());

// Only the parts that are not zero, most urgent first, such as "1 to fix · 1 in progress".
const summary = computed(() =>
    [
        { count: props.counts.returned, key: 'summaryReturned' },
        { count: props.counts.in_progress, key: 'summaryInProgress' },
        { count: props.counts.assigned, key: 'summaryAssigned' },
    ]
        .filter((part) => part.count > 0)
        .map((part) =>
            t(`technicianDashboard.${part.key}`, { count: part.count }),
        )
        .join(' · '),
);

// The four numbers at the top. Each one opens the list of that status.
const cards = [
    {
        status: 'assigned',
        icon: ClipboardList,
        tile: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-200',
    },
    {
        status: 'in_progress',
        icon: Hammer,
        tile: 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-200',
    },
    {
        status: 'returned',
        icon: Undo2,
        tile: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200',
    },
    {
        status: 'submitted',
        icon: Clock,
        tile: 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-200',
    },
] as const;
</script>

<template>
    <Head :title="t('technicianDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <!-- Welcome banner -->
        <section
            class="relative overflow-hidden rounded-2xl bg-linear-to-r from-[#0866db] to-[#10254a] px-6 py-4 text-white shadow-sm md:px-7 md:py-5"
        >
            <svg
                class="pointer-events-none absolute inset-y-0 end-0 h-full w-1/2 opacity-40"
                viewBox="0 0 400 200"
                preserveAspectRatio="xMaxYMid slice"
                fill="none"
                aria-hidden="true"
            >
                <path
                    v-for="r in [180, 210, 240, 270, 300, 330]"
                    :key="r"
                    :d="`M ${450 - r} 260 A ${r} ${r} 0 0 1 450 ${260 - r}`"
                    stroke="#7dd3fc"
                    stroke-width="1"
                />
            </svg>

            <div class="relative space-y-1">
                <p class="text-sm font-medium text-blue-100">{{ today }}</p>
                <h1 class="text-xl font-semibold tracking-tight md:text-2xl">
                    {{ t('adminDashboard.hello', { name: firstName }) }}
                </h1>
                <p class="max-w-2xl text-blue-100">
                    <template v-if="summary">
                        {{ t('technicianDashboard.summaryLead') }}
                        {{ summary }}
                    </template>
                    <template v-else>
                        {{ t('technicianDashboard.summaryEmpty') }}
                    </template>
                </p>
            </div>
        </section>

        <!-- Four numbers -->
        <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <li v-for="card in cards" :key="card.status">
                <Link
                    :href="workOrders({ query: { status: card.status } })"
                    class="flex h-full items-center gap-4 rounded-2xl border bg-card p-5 shadow-sm transition-colors outline-none hover:bg-accent/50 focus-visible:ring-2 focus-visible:ring-ring"
                    :data-test="`count-${card.status}`"
                >
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl"
                        :class="card.tile"
                    >
                        <component
                            :is="card.icon"
                            class="size-5"
                            aria-hidden="true"
                        />
                    </span>
                    <span>
                        <span class="block text-sm text-muted-foreground">
                            {{ t(`workOrders.status.${card.status}`) }}
                        </span>
                        <span
                            class="block text-2xl font-semibold tabular-nums"
                        >
                            {{ counts[card.status] }}
                        </span>
                    </span>
                </Link>
            </li>
        </ul>

        <!-- What came back is first: the office is waiting for it. -->
        <section
            v-if="returned.length"
            class="rounded-2xl border border-red-200 bg-red-50 p-5 dark:border-red-500/30 dark:bg-red-500/10"
        >
            <div class="mb-4 flex items-start gap-3">
                <CircleAlert
                    class="mt-0.5 size-5 shrink-0 text-red-600 dark:text-red-400"
                    aria-hidden="true"
                />
                <p class="text-sm text-red-800 dark:text-red-200">
                    {{ t('technicianDashboard.fixHint') }}
                </p>
            </div>
            <WorkOrderSection
                :title="t('technicianDashboard.returned')"
                status="returned"
                :work-orders="returned"
                :total="counts.returned"
            />
        </section>

        <div
            v-if="inProgress.length"
            class="rounded-2xl border bg-card p-5 shadow-sm"
        >
            <WorkOrderSection
                :title="t('technicianDashboard.inProgress')"
                status="in_progress"
                :work-orders="inProgress"
                :total="counts.in_progress"
            />
        </div>

        <div
            v-if="assigned.length"
            class="rounded-2xl border bg-card p-5 shadow-sm"
        >
            <WorkOrderSection
                :title="t('technicianDashboard.assigned')"
                status="assigned"
                :work-orders="assigned"
                :total="counts.assigned"
            />
        </div>

        <DashboardEmptyState
            v-if="!returned.length && !inProgress.length && !assigned.length"
            :icon="Wrench"
            :title="t('technicianDashboard.emptyTitle')"
            :description="t('technicianDashboard.emptyDescription')"
        />
    </div>
</template>
