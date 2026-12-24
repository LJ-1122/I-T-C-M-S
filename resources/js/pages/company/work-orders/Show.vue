<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Ban, Pencil, Play, UserRoundCheck } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import AlertError from '@/components/AlertError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import AssignDialog from '@/components/work-orders/AssignDialog.vue';
import DecisionDialog from '@/components/work-orders/DecisionDialog.vue';
import StatusBadge from '@/components/work-orders/StatusBadge.vue';
import SubmitWork from '@/components/work-orders/SubmitWork.vue';
import WorkOrderHistory from '@/components/work-orders/WorkOrderHistory.vue';
import { useDates } from '@/composables/useDates';
import { show as showPhoto } from '@/routes/photos';
import { edit, index, start } from '@/routes/work-orders';
import type {
    TeamWithTechnicians,
    WorkOrderDetails,
    WorkOrderEvent,
    WorkOrderRound,
} from '@/types/work-orders';

const props = defineProps<{
    workOrder: WorkOrderDetails;
    can: Record<
        | 'edit'
        | 'assign'
        | 'changeTeam'
        | 'review'
        | 'cancel'
        | 'start'
        | 'submit',
        boolean
    >;
    returnReason: string | null;
    rounds: WorkOrderRound[];
    events: WorkOrderEvent[];
    teams: TeamWithTechnicians[];
}>();

const { t } = useI18n();
const { day, dateTime } = useDates();
const page = usePage();

const assigning = ref(false);
const decision = ref<'approve' | 'return' | 'cancel' | null>(null);
const startForm = useForm({});

const openRound = computed(() =>
    props.rounds.find((round) => round.state === 'open'),
);
// The newest first, because that is the one to review.
const finishedRounds = computed(() =>
    props.rounds.filter((round) => round.state !== 'open').reverse(),
);
const conflict = computed(() => page.props.errors.work_order);
const mapHref = computed(
    () =>
        `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(props.workOrder.address)}`,
);

function startWork() {
    startForm
        .transform(() => ({ version: props.workOrder.version }))
        .submit(start(props.workOrder.id), { preserveScroll: true });
}
</script>

<template>
    <Head :title="`#${workOrder.number} ${workOrder.title}`" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="space-y-3 border-b border-border/70 pb-5">
            <Link
                :href="index()"
                class="inline-flex items-center gap-1.5 rounded-md text-sm text-muted-foreground outline-none hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring"
            >
                <ArrowLeft class="size-4 rtl:-scale-x-100" aria-hidden="true" />
                {{ t('workOrders.title') }}
            </Link>
            <h1 class="text-2xl font-semibold tracking-tight break-words">
                <span class="text-muted-foreground">
                    <bdi>#{{ workOrder.number }}</bdi>
                </span>
                <bdi class="ms-2">{{ workOrder.title }}</bdi>
            </h1>
            <div class="flex flex-wrap items-center gap-2">
                <StatusBadge :status="workOrder.status" />
                <Badge v-if="workOrder.is_late" variant="destructive">
                    {{ t('workOrders.late') }}
                </Badge>
            </div>
            <div
                v-if="can.assign || can.edit || can.cancel"
                class="flex flex-wrap gap-2"
            >
                <Button
                    v-if="can.assign"
                    :variant="workOrder.technician_id ? 'outline' : 'default'"
                    data-test="assign"
                    @click="assigning = true"
                >
                    <UserRoundCheck class="size-4" aria-hidden="true" />
                    {{
                        workOrder.technician_id
                            ? t('workOrders.reassign')
                            : t('workOrders.assign')
                    }}
                </Button>
                <Button v-if="can.edit" variant="outline" as-child>
                    <Link :href="edit(workOrder.id)" data-test="edit">
                        <Pencil class="size-4" aria-hidden="true" />
                        {{ t('common.edit') }}
                    </Link>
                </Button>
                <Button
                    v-if="can.cancel"
                    variant="ghost"
                    class="text-destructive hover:text-destructive"
                    data-test="cancel"
                    @click="decision = 'cancel'"
                >
                    <Ban class="size-4" aria-hidden="true" />
                    {{ t('workOrders.decisions.cancel.confirm') }}
                </Button>
            </div>
        </div>

        <AlertError v-if="conflict" :errors="[conflict]" />

        <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
            <div class="grid min-w-0 gap-6">
                <Card v-if="can.start">
                    <CardContent class="grid gap-3">
                        <p class="text-sm text-muted-foreground">
                            {{ t('workOrders.startHint') }}
                        </p>
                        <Button
                            size="lg"
                            class="w-full sm:w-fit"
                            :disabled="startForm.processing"
                            data-test="start"
                            @click="startWork"
                        >
                            <Spinner v-if="startForm.processing" />
                            <Play
                                v-else
                                class="size-4 rtl:-scale-x-100"
                                aria-hidden="true"
                            />
                            {{ t('workOrders.start') }}
                        </Button>
                    </CardContent>
                </Card>

                <div
                    v-if="returnReason"
                    class="rounded-lg border border-destructive/40 bg-destructive/5 p-4"
                    data-test="return-reason"
                >
                    <p class="text-sm font-medium">
                        {{ t('workOrders.returnedBecause') }}
                    </p>
                    <p class="mt-1 text-sm break-words whitespace-pre-line">
                        <bdi>{{ returnReason }}</bdi>
                    </p>
                </div>

                <Card v-if="can.submit && openRound">
                    <CardHeader>
                        <CardTitle>{{ t('workOrders.yourWork') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <SubmitWork
                            :key="openRound.id"
                            :work-order="workOrder"
                            :round="openRound"
                        />
                    </CardContent>
                </Card>

                <Card
                    v-for="(round, position) in finishedRounds"
                    :key="round.id"
                    data-test="round"
                >
                    <CardHeader>
                        <CardTitle>
                            {{
                                round.number === null
                                    ? t('workOrders.abandoned')
                                    : t('workOrders.submission', {
                                          number: round.number,
                                      })
                            }}
                        </CardTitle>
                        <p class="text-sm text-muted-foreground">
                            <bdi>{{ round.technician }}</bdi>
                            <template v-if="round.submitted_at">
                                <span aria-hidden="true"> · </span>
                                {{ dateTime(round.submitted_at) }}
                            </template>
                        </p>
                    </CardHeader>
                    <CardContent class="grid gap-4">
                        <p
                            v-if="round.notes"
                            class="text-sm break-words whitespace-pre-line"
                        >
                            <bdi>{{ round.notes }}</bdi>
                        </p>
                        <ul
                            v-if="round.photos.length"
                            class="grid grid-cols-3 gap-2 sm:grid-cols-4"
                        >
                            <li v-for="(photo, n) in round.photos" :key="photo">
                                <a
                                    :href="showPhoto.url(photo)"
                                    target="_blank"
                                    rel="noopener"
                                    class="block rounded-lg outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    <img
                                        :src="showPhoto.url(photo)"
                                        :alt="
                                            t('workOrders.photoNumber', {
                                                number: n + 1,
                                            })
                                        "
                                        loading="lazy"
                                        class="aspect-square w-full rounded-lg border object-cover"
                                    />
                                </a>
                            </li>
                        </ul>
                        <div
                            v-if="can.review && position === 0"
                            class="flex flex-wrap gap-2 border-t pt-4"
                        >
                            <Button
                                data-test="approve"
                                @click="decision = 'approve'"
                            >
                                {{ t('workOrders.decisions.approve.confirm') }}
                            </Button>
                            <Button
                                variant="outline"
                                data-test="return"
                                @click="decision = 'return'"
                            >
                                {{ t('workOrders.decisions.return.confirm') }}
                            </Button>
                        </div>
                    </CardContent>
                </Card>

                <Card v-if="events.length">
                    <CardHeader>
                        <CardTitle>{{ t('workOrders.history') }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <WorkOrderHistory :events="events" />
                    </CardContent>
                </Card>
            </div>

            <!-- On a phone the details come first: a technician needs the address. -->
            <Card class="max-lg:order-first">
                <CardHeader>
                    <CardTitle>{{ t('workOrders.details') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <dl
                        class="grid gap-4 text-sm [&_dt]:text-muted-foreground [&>div]:grid [&>div]:gap-0.5"
                    >
                        <div>
                            <dt>{{ t('workOrders.fields.address') }}</dt>
                            <dd class="break-words">
                                <a
                                    :href="mapHref"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-highlight underline underline-offset-4"
                                >
                                    <bdi>{{ workOrder.address }}</bdi>
                                </a>
                            </dd>
                        </div>
                        <div
                            v-if="
                                workOrder.customer_name ||
                                workOrder.customer_phone
                            "
                        >
                            <dt>{{ t('workOrders.customer') }}</dt>
                            <dd v-if="workOrder.customer_name">
                                <bdi>{{ workOrder.customer_name }}</bdi>
                            </dd>
                            <dd v-if="workOrder.customer_phone">
                                <a
                                    :href="`tel:${workOrder.customer_phone}`"
                                    class="text-highlight underline underline-offset-4"
                                >
                                    <bdi dir="ltr">{{
                                        workOrder.customer_phone
                                    }}</bdi>
                                </a>
                            </dd>
                        </div>
                        <div v-if="workOrder.scheduled_for">
                            <dt>{{ t('workOrders.fields.scheduled_for') }}</dt>
                            <dd>{{ day(workOrder.scheduled_for) }}</dd>
                        </div>
                        <div>
                            <dt>{{ t('workOrders.fields.job_type_id') }}</dt>
                            <dd>
                                <bdi>{{ workOrder.job_type }}</bdi>
                            </dd>
                        </div>
                        <div v-if="workOrder.description">
                            <dt>{{ t('workOrders.fields.description') }}</dt>
                            <dd class="break-words whitespace-pre-line">
                                <bdi>{{ workOrder.description }}</bdi>
                            </dd>
                        </div>
                        <div>
                            <dt>{{ t('workOrders.team') }}</dt>
                            <dd>
                                <bdi>{{ workOrder.team }}</bdi>
                            </dd>
                        </div>
                        <div>
                            <dt>{{ t('roles.technician.short') }}</dt>
                            <dd>
                                <bdi>{{
                                    workOrder.technician ??
                                    t('workOrders.noTechnician')
                                }}</bdi>
                            </dd>
                        </div>
                        <div>
                            <dt>{{ t('workOrders.createdAt') }}</dt>
                            <dd>{{ dateTime(workOrder.created_at) }}</dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>
        </div>

        <AssignDialog
            v-if="can.assign"
            v-model:open="assigning"
            :work-order="workOrder"
            :teams="teams"
            :can-change-team="can.changeTeam"
        />
        <DecisionDialog v-model="decision" :work-order="workOrder" />
    </div>
</template>
