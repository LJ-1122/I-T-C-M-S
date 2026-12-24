<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { CalendarDays, ChevronRight, MapPin, User } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import { Badge } from '@/components/ui/badge';
import StatusBadge from '@/components/work-orders/StatusBadge.vue';
import { useDates } from '@/composables/useDates';
import { show } from '@/routes/work-orders';
import type { WorkOrderRow } from '@/types/work-orders';

defineProps<{
    workOrders: WorkOrderRow[];
}>();

const { t } = useI18n();
const { day } = useDates();
</script>

<template>
    <ul class="divide-y overflow-hidden rounded-xl border bg-card shadow-sm">
        <li v-for="order in workOrders" :key="order.id" data-test="work-order">
            <Link
                :href="show(order.id)"
                class="flex items-center gap-3 p-4 transition-colors outline-none hover:bg-accent/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
            >
                <div class="min-w-0 flex-1 space-y-1.5">
                    <p class="flex flex-wrap items-center gap-2">
                        <span class="text-sm text-muted-foreground">
                            <bdi>#{{ order.number }}</bdi>
                        </span>
                        <span class="font-medium break-words">
                            <bdi>{{ order.title }}</bdi>
                        </span>
                    </p>
                    <p
                        class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted-foreground"
                    >
                        <span class="inline-flex min-w-0 items-center gap-1.5">
                            <MapPin
                                class="size-3.5 shrink-0"
                                aria-hidden="true"
                            />
                            <bdi class="truncate">{{ order.address }}</bdi>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <User
                                class="size-3.5 shrink-0"
                                aria-hidden="true"
                            />
                            <bdi>{{
                                order.technician ?? t('workOrders.noTechnician')
                            }}</bdi>
                        </span>
                        <span
                            v-if="order.scheduled_for"
                            class="inline-flex items-center gap-1.5"
                        >
                            <CalendarDays
                                class="size-3.5 shrink-0"
                                aria-hidden="true"
                            />
                            {{ day(order.scheduled_for) }}
                        </span>
                    </p>
                </div>
                <div class="flex shrink-0 flex-col items-end gap-1.5">
                    <StatusBadge :status="order.status" />
                    <Badge v-if="order.is_late" variant="destructive">
                        {{ t('workOrders.late') }}
                    </Badge>
                </div>
                <ChevronRight
                    class="hidden size-4 shrink-0 text-muted-foreground sm:block rtl:-scale-x-100"
                    aria-hidden="true"
                />
            </Link>
        </li>
    </ul>
</template>
