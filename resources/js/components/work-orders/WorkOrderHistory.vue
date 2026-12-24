<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import { useDates } from '@/composables/useDates';
import type { WorkOrderEvent } from '@/types/work-orders';

defineProps<{
    events: WorkOrderEvent[];
}>();

const { t } = useI18n();
const { day, dateTime } = useDates();

const value = (field: string, text: string | null) =>
    text === null || text === ''
        ? '—'
        : field === 'scheduled_for'
          ? day(text)
          : text;
</script>

<template>
    <ol class="space-y-4 border-s ps-4">
        <li v-for="event in events" :key="event.id" data-test="event">
            <p class="text-sm">
                <span class="font-medium">
                    {{ t(`workOrders.events.${event.type}`) }}
                </span>
                <template v-if="event.technician">
                    <span aria-hidden="true"> · </span>
                    <template v-if="event.previous_technician">
                        <bdi>{{ event.previous_technician }}</bdi>
                        <!-- The spaces are inside, because Vue removes those at the end of a block. -->
                        {{ ` ${t('workOrders.to')} ` }}
                    </template>
                    <bdi>{{ event.technician }}</bdi>
                </template>
            </p>
            <p v-if="event.reason" class="mt-1 text-sm break-words">
                <bdi>{{ event.reason }}</bdi>
            </p>
            <ul v-if="event.edits" class="mt-1 text-sm text-muted-foreground">
                <li
                    v-for="(edit, field) in event.edits"
                    :key="field"
                    class="break-words"
                >
                    {{ t(`workOrders.fields.${field}`) }}:
                    <bdi class="line-through">{{
                        value(String(field), edit.old)
                    }}</bdi>
                    {{ t('workOrders.to') }}
                    <bdi class="text-foreground">{{
                        value(String(field), edit.new)
                    }}</bdi>
                </li>
            </ul>
            <p class="mt-1 text-xs text-muted-foreground">
                <bdi>{{ event.user }}</bdi>
                <span aria-hidden="true"> · </span>
                <time :datetime="event.created_at">
                    {{ dateTime(event.created_at) }}
                </time>
            </p>
        </li>
    </ol>
</template>
