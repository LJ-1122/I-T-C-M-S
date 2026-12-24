<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ClipboardList, ListChecks, Plus, Search } from '@lucide/vue';
import { useDebounceFn } from '@vueuse/core';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import WorkOrderRows from '@/components/work-orders/WorkOrderRows.vue';
import { dashboard } from '@/routes';
import { create, index } from '@/routes/work-orders';
import { WORK_ORDER_STATUSES } from '@/types/work-orders';
import type {
    WorkOrderCounts,
    WorkOrderRow,
    WorkOrderStatus,
} from '@/types/work-orders';

const props = defineProps<{
    workOrders: {
        data: WorkOrderRow[];
        prev_page_url: string | null;
        next_page_url: string | null;
        current_page: number;
        last_page: number;
    };
    counts: WorkOrderCounts;
    filters: { status: WorkOrderStatus | null; search: string };
    canCreate: boolean;
    /** The company has no job type or no team yet, so nobody can create a work order. */
    needsSetup: boolean;
}>();

const { t } = useI18n();
const page = usePage();
const isAdmin = computed(() => page.props.auth.role === 'company_admin');
const search = ref(props.filters.search);

const total = computed(() =>
    Object.values(props.counts).reduce((sum, count) => sum + count, 0),
);
const tabs = computed(() => [
    { status: null, label: t('common.all'), count: total.value },
    ...WORK_ORDER_STATUSES.map((status) => ({
        status,
        label: t(`workOrders.status.${status}`),
        count: props.counts[status],
    })),
]);

const query = (status: WorkOrderStatus | null) => ({
    ...(status ? { status } : {}),
    ...(search.value ? { search: search.value } : {}),
});

const runSearch = useDebounceFn(
    () =>
        router.get(index({ query: query(props.filters.status) }), undefined, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }),
    300,
);
</script>

<template>
    <Head :title="t('workOrders.title')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('nav.company')"
            :title="t('workOrders.title')"
            :subtitle="t('workOrders.subtitle')"
        >
            <template v-if="canCreate" #actions>
                <Button as-child>
                    <Link :href="create()" data-test="new-work-order">
                        <Plus class="size-4" aria-hidden="true" />
                        {{ t('workOrders.add') }}
                    </Link>
                </Button>
            </template>
        </DashboardHeader>

        <div class="grid gap-3">
            <div class="relative">
                <Search
                    class="pointer-events-none absolute inset-y-0 start-3 my-auto size-4 text-muted-foreground"
                    aria-hidden="true"
                />
                <Input
                    v-model="search"
                    type="search"
                    class="ps-9"
                    :aria-label="t('common.search')"
                    :placeholder="t('workOrders.searchPlaceholder')"
                    @update:model-value="runSearch"
                />
            </div>
            <nav
                class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 md:mx-0 md:flex-wrap md:px-0"
                :aria-label="t('workOrders.statusFilter')"
            >
                <Link
                    v-for="tab in tabs"
                    :key="tab.status ?? 'all'"
                    :href="index({ query: query(tab.status) })"
                    preserve-state
                    preserve-scroll
                    :aria-current="
                        filters.status === tab.status ? 'true' : undefined
                    "
                    class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full border bg-card px-3.5 text-sm transition-colors outline-none hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring aria-[current]:border-primary aria-[current]:bg-primary aria-[current]:text-primary-foreground"
                >
                    {{ tab.label }}
                    <span class="tabular-nums">{{ tab.count }}</span>
                </Link>
            </nav>
        </div>

        <DashboardEmptyState
            v-if="needsSetup && total === 0"
            :icon="ListChecks"
            :title="t('workOrders.setupTitle')"
            :description="
                isAdmin
                    ? t('workOrders.setupDescription')
                    : t('workOrders.setupFollowUp')
            "
        >
            <Button v-if="isAdmin" as-child>
                <Link :href="dashboard()" data-test="open-setup">
                    {{ t('workOrders.setupLink') }}
                </Link>
            </Button>
        </DashboardEmptyState>
        <DashboardEmptyState
            v-else-if="workOrders.data.length === 0"
            :icon="ClipboardList"
            :title="
                total === 0 ? t('workOrders.emptyTitle') : t('common.noResults')
            "
            :description="
                total === 0
                    ? t('workOrders.emptyDescription')
                    : t('workOrders.noMatch')
            "
        />
        <WorkOrderRows v-else :work-orders="workOrders.data" />

        <nav
            v-if="workOrders.last_page > 1"
            class="flex items-center justify-between gap-3"
            :aria-label="t('common.pages')"
        >
            <Button
                variant="outline"
                as-child
                :class="{ invisible: !workOrders.prev_page_url }"
            >
                <Link :href="workOrders.prev_page_url ?? '#'">
                    {{ t('common.previous') }}
                </Link>
            </Button>
            <span class="text-sm text-muted-foreground">
                {{
                    t('common.pageOf', {
                        page: workOrders.current_page,
                        pages: workOrders.last_page,
                    })
                }}
            </span>
            <Button
                variant="outline"
                as-child
                :class="{ invisible: !workOrders.next_page_url }"
            >
                <Link :href="workOrders.next_page_url ?? '#'">
                    {{ t('common.next') }}
                </Link>
            </Button>
        </nav>
    </div>
</template>
