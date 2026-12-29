<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    CircleCheck,
    CircleDashed,
    ClipboardCheck,
    Clock,
    Inbox,
    Plus,
    Undo2,
    UserCheck,
} from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import StatusBadge from '@/components/work-orders/StatusBadge.vue';
import { useDates } from '@/composables/useDates';
import { index as jobTypes } from '@/routes/job-types';
import { edit as security } from '@/routes/security';
import { index as staff } from '@/routes/staff';
import { index as teams } from '@/routes/teams';
import { create, show, index as workOrders } from '@/routes/work-orders';
import type {
    WorkOrderCounts,
    WorkOrderRow,
    WorkOrderStatus,
} from '@/types/work-orders';
import { WORK_ORDER_STATUSES } from '@/types/work-orders';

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
const { date, day } = useDates();
const page = usePage();

const firstName = computed(
    () => (page.props.auth.user?.name ?? '').split(' ')[0],
);
const today = date(new Date().toISOString());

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

// The four numbers at the top. Each one opens the list of that status.
const cards = [
    {
        status: 'new',
        icon: Inbox,
        tile: 'bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-200',
    },
    {
        status: 'assigned',
        icon: UserCheck,
        tile: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-200',
    },
    {
        status: 'submitted',
        icon: Clock,
        tile: 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-200',
    },
    {
        status: 'returned',
        icon: Undo2,
        tile: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200',
    },
] as const;

// One color per status for the overview bar and its legend.
const barColor: Record<WorkOrderStatus, string> = {
    new: 'bg-slate-400',
    assigned: 'bg-blue-600',
    in_progress: 'bg-sky-400',
    submitted: 'bg-orange-500',
    returned: 'bg-red-500',
    approved: 'bg-emerald-500',
    cancelled: 'bg-gray-300 dark:bg-gray-500',
};
const total = computed(() =>
    WORK_ORDER_STATUSES.reduce((sum, status) => sum + props.counts[status], 0),
);
const shown = computed(() =>
    WORK_ORDER_STATUSES.filter((status) => props.counts[status] > 0),
);

// The two tables: work to review, then work without a technician.
const tables = computed(() => [
    {
        key: 'review',
        title: t('workOrders.toReview'),
        status: 'submitted' as const,
        rows: props.toReview,
        total: props.counts.submitted,
        action: t('followUpDashboard.table.review'),
    },
    {
        key: 'assign',
        title: t('workOrders.unassigned'),
        status: 'new' as const,
        rows: props.unassigned,
        total: props.counts.new,
        action: t('followUpDashboard.table.assign'),
    },
]);
</script>

<template>
    <Head :title="t('adminDashboard.metaTitle')" />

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

            <div
                class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between"
            >
                <div class="space-y-1">
                    <p class="text-sm font-medium text-blue-100">
                        {{ today }}
                    </p>
                    <h1
                        class="text-xl font-semibold tracking-tight md:text-2xl"
                    >
                        {{ t('adminDashboard.hello', { name: firstName }) }}
                    </h1>
                    <p class="max-w-2xl text-blue-100">
                        <template v-if="setup.workOrders > 0">
                            {{
                                t('adminDashboard.summary', {
                                    new: counts.new,
                                    submitted: counts.submitted,
                                })
                            }}
                        </template>
                        <template v-else>
                            {{ t('adminDashboard.subtitle') }}
                        </template>
                    </p>
                </div>

                <div
                    v-if="setup.teams > 0 && setup.jobTypes > 0"
                    class="flex flex-wrap gap-2"
                >
                    <Button
                        as-child
                        class="bg-white text-[#0866db] hover:bg-blue-50"
                    >
                        <Link :href="create()">
                            <Plus class="size-4" aria-hidden="true" />
                            {{ t('workOrders.add') }}
                        </Link>
                    </Button>
                    <Button
                        v-if="counts.new > 0"
                        as-child
                        variant="outline"
                        class="border-white/40 bg-white/10 text-white hover:bg-white/20 hover:text-white"
                    >
                        <Link :href="workOrders({ query: { status: 'new' } })">
                            {{ t('adminDashboard.assignNow') }}
                        </Link>
                    </Button>
                </div>
            </div>
        </section>

        <!-- Setup steps, until the company is ready -->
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
            <!-- Four numbers -->
            <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <li v-for="card in cards" :key="card.status">
                    <Link
                        :href="workOrders({ query: { status: card.status } })"
                        class="block h-full rounded-2xl border bg-card p-5 shadow-sm transition-colors outline-none hover:bg-accent/50 focus-visible:ring-2 focus-visible:ring-ring"
                        :data-test="`count-${card.status}`"
                    >
                        <span class="flex items-center gap-3">
                            <span
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl"
                                :class="card.tile"
                            >
                                <component
                                    :is="card.icon"
                                    class="size-5"
                                    aria-hidden="true"
                                />
                            </span>
                            <span
                                class="text-sm font-medium text-muted-foreground"
                            >
                                {{ t(`workOrders.status.${card.status}`) }}
                            </span>
                        </span>
                        <span
                            class="mt-4 block text-3xl font-semibold tabular-nums"
                        >
                            {{ counts[card.status] }}
                        </span>
                    </Link>
                </li>
            </ul>

            <div class="grid gap-6 lg:grid-cols-3">
                <!-- The tables: the review comes first, the technicians wait for it -->
                <div class="grid content-start gap-6 lg:col-span-2">
                    <template v-for="table in tables" :key="table.key">
                        <section
                            v-if="table.rows.length"
                            class="overflow-hidden rounded-2xl border bg-card shadow-sm"
                        >
                            <div
                                class="flex items-baseline justify-between gap-3 p-5 pb-3"
                            >
                                <h2 class="text-lg font-semibold">
                                    {{ table.title }}
                                </h2>
                                <Link
                                    v-if="table.total > table.rows.length"
                                    :href="
                                        workOrders({
                                            query: { status: table.status },
                                        })
                                    "
                                    class="text-sm text-highlight underline underline-offset-4"
                                >
                                    {{
                                        t('workOrders.seeAll', {
                                            count: table.total,
                                        })
                                    }}
                                </Link>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[640px] text-sm">
                                    <thead
                                        class="border-y bg-muted/50 text-xs text-muted-foreground uppercase"
                                    >
                                        <tr>
                                            <th
                                                class="px-5 py-2.5 text-start font-medium"
                                            >
                                                #
                                            </th>
                                            <th
                                                class="px-3 py-2.5 text-start font-medium"
                                            >
                                                {{
                                                    t('workOrders.fields.title')
                                                }}
                                            </th>
                                            <th
                                                class="px-3 py-2.5 text-start font-medium"
                                            >
                                                {{
                                                    t(
                                                        'workOrders.fields.job_type_id',
                                                    )
                                                }}
                                            </th>
                                            <th
                                                class="px-3 py-2.5 text-start font-medium"
                                            >
                                                {{
                                                    t(
                                                        'followUpDashboard.table.technician',
                                                    )
                                                }}
                                            </th>
                                            <th
                                                class="px-3 py-2.5 text-start font-medium"
                                            >
                                                {{
                                                    t(
                                                        'workOrders.fields.scheduled_for',
                                                    )
                                                }}
                                            </th>
                                            <th
                                                class="px-3 py-2.5 text-start font-medium"
                                            >
                                                {{
                                                    t(
                                                        'followUpDashboard.table.status',
                                                    )
                                                }}
                                            </th>
                                            <th class="px-5 py-2.5">
                                                <span class="sr-only">
                                                    {{ table.action }}
                                                </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                        <tr
                                            v-for="order in table.rows"
                                            :key="order.id"
                                            class="transition-colors hover:bg-accent/40"
                                            data-test="work-order"
                                        >
                                            <td
                                                class="px-5 py-3 text-muted-foreground tabular-nums"
                                            >
                                                <bdi>#{{ order.number }}</bdi>
                                            </td>
                                            <td class="px-3 py-3">
                                                <p class="font-medium">
                                                    <bdi>{{ order.title }}</bdi>
                                                </p>
                                                <p
                                                    class="text-xs text-muted-foreground"
                                                >
                                                    <bdi>{{
                                                        order.address
                                                    }}</bdi>
                                                </p>
                                            </td>
                                            <td class="px-3 py-3">
                                                <bdi>{{ order.job_type }}</bdi>
                                            </td>
                                            <td class="px-3 py-3">
                                                <bdi v-if="order.technician">{{
                                                    order.technician
                                                }}</bdi>
                                                <span
                                                    v-else
                                                    class="text-muted-foreground"
                                                >
                                                    {{
                                                        t(
                                                            'workOrders.noTechnician',
                                                        )
                                                    }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-3 py-3 whitespace-nowrap"
                                            >
                                                {{ day(order.scheduled_for) }}
                                            </td>
                                            <td class="px-3 py-3">
                                                <span
                                                    class="flex flex-wrap gap-1.5"
                                                >
                                                    <StatusBadge
                                                        :status="order.status"
                                                    />
                                                    <Badge
                                                        v-if="order.is_late"
                                                        variant="destructive"
                                                    >
                                                        {{
                                                            t('workOrders.late')
                                                        }}
                                                    </Badge>
                                                </span>
                                            </td>
                                            <td class="px-5 py-3 text-end">
                                                <Button as-child size="sm">
                                                    <Link
                                                        :href="show(order.id)"
                                                    >
                                                        {{ table.action }}
                                                    </Link>
                                                </Button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </template>
                </div>

                <!-- Every status of the company in one bar -->
                <section class="h-fit rounded-2xl border bg-card p-5 shadow-sm">
                    <div class="flex items-baseline justify-between gap-2">
                        <h2 class="text-lg font-semibold">
                            {{ t('adminDashboard.overview') }}
                        </h2>
                        <span class="text-sm text-muted-foreground">
                            {{
                                t('adminDashboard.overviewTotal', {
                                    count: total,
                                })
                            }}
                        </span>
                    </div>
                    <div
                        class="mt-4 flex h-3 gap-1 overflow-hidden rounded-full bg-muted"
                        aria-hidden="true"
                    >
                        <span
                            v-for="status in shown"
                            :key="status"
                            :class="barColor[status]"
                            :style="{ flexGrow: counts[status] }"
                        />
                    </div>
                    <ul class="mt-5 grid gap-2.5 text-sm">
                        <li
                            v-for="status in shown"
                            :key="status"
                            class="flex items-center gap-2"
                        >
                            <span
                                class="size-2.5 rounded-sm"
                                :class="barColor[status]"
                                aria-hidden="true"
                            />
                            <Link
                                :href="workOrders({ query: { status } })"
                                class="flex-1 text-muted-foreground hover:text-foreground"
                            >
                                {{ t(`workOrders.status.${status}`) }}
                            </Link>
                            <span class="font-semibold tabular-nums">
                                {{ counts[status] }}
                            </span>
                        </li>
                    </ul>
                </section>
            </div>

            <DashboardEmptyState
                v-if="!toReview.length && !unassigned.length"
                :icon="ClipboardCheck"
                :title="t('workOrders.nothingWaiting')"
                :description="t('workOrders.nothingWaitingHint')"
            />
        </template>
    </div>
</template>
