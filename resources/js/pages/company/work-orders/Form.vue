<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import FormSelect from '@/components/FormSelect.vue';
import FormTextarea from '@/components/FormTextarea.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { index, show, store, update } from '@/routes/work-orders';
import type { TeamWithTechnicians } from '@/types/work-orders';

const props = defineProps<{
    workOrder: {
        id: number;
        number: number;
        version: number;
        title: string;
        description: string | null;
        job_type_id: number;
        customer_name: string | null;
        customer_phone: string | null;
        address: string;
    } | null;
    scheduledFor: string | null;
    jobTypes: { id: number; name: string }[];
    teams: TeamWithTechnicians[];
}>();

const { t } = useI18n();
const optional = computed(() => t('auth.register.optional'));

const form = useForm({
    title: props.workOrder?.title ?? '',
    description: props.workOrder?.description ?? '',
    job_type_id: props.workOrder?.job_type_id ?? null,
    customer_name: props.workOrder?.customer_name ?? '',
    customer_phone: props.workOrder?.customer_phone ?? '',
    address: props.workOrder?.address ?? '',
    scheduled_for: props.scheduledFor ?? '',
    version: props.workOrder?.version ?? null,
    // With one team there is nothing to choose.
    team_id: props.teams.length === 1 ? props.teams[0].id : null,
    technician_id: null as number | null,
});

const technicians = computed(
    () =>
        props.teams.find((team) => team.id === form.team_id)?.technicians ?? [],
);
const title = computed(() =>
    props.workOrder
        ? t('workOrders.editTitle', { number: props.workOrder.number })
        : t('workOrders.add'),
);

function save() {
    form.submit(props.workOrder ? update(props.workOrder.id) : store());
}
</script>

<template>
    <Head :title="title" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('workOrders.title')"
            :title="title"
            :subtitle="t('workOrders.formSubtitle')"
        />

        <Card class="max-w-3xl">
            <CardContent>
                <form class="grid gap-5 sm:grid-cols-2" @submit.prevent="save">
                    <FormField
                        id="title"
                        class="sm:col-span-2"
                        :label="t('workOrders.fields.title')"
                        :error="form.errors.title"
                    >
                        <Input
                            id="title"
                            v-model="form.title"
                            v-focus
                            required
                            maxlength="150"
                            autocomplete="off"
                            :placeholder="t('workOrders.titleExample')"
                        />
                    </FormField>
                    <FormField
                        id="job_type_id"
                        :label="t('workOrders.fields.job_type_id')"
                        :error="form.errors.job_type_id"
                    >
                        <FormSelect
                            id="job_type_id"
                            v-model="form.job_type_id"
                            required
                            :placeholder="t('common.choose')"
                            :options="jobTypes"
                        />
                    </FormField>
                    <FormField
                        id="scheduled_for"
                        :label="t('workOrders.fields.scheduled_for')"
                        :optional="optional"
                        :error="form.errors.scheduled_for"
                    >
                        <Input
                            id="scheduled_for"
                            v-model="form.scheduled_for"
                            type="date"
                        />
                    </FormField>
                    <FormField
                        id="address"
                        class="sm:col-span-2"
                        :label="t('workOrders.fields.address')"
                        :error="form.errors.address"
                    >
                        <Input
                            id="address"
                            v-model="form.address"
                            required
                            maxlength="255"
                            autocomplete="off"
                        />
                    </FormField>
                    <FormField
                        id="customer_name"
                        :label="t('workOrders.fields.customer_name')"
                        :optional="optional"
                        :error="form.errors.customer_name"
                    >
                        <Input
                            id="customer_name"
                            v-model="form.customer_name"
                            maxlength="150"
                            autocomplete="off"
                        />
                    </FormField>
                    <FormField
                        id="customer_phone"
                        :label="t('workOrders.fields.customer_phone')"
                        :optional="optional"
                        :error="form.errors.customer_phone"
                    >
                        <Input
                            id="customer_phone"
                            v-model="form.customer_phone"
                            type="tel"
                            dir="ltr"
                            maxlength="30"
                            autocomplete="off"
                        />
                    </FormField>
                    <FormField
                        id="description"
                        class="sm:col-span-2"
                        :label="t('workOrders.fields.description')"
                        :optional="optional"
                        :error="form.errors.description"
                    >
                        <FormTextarea
                            id="description"
                            v-model="form.description"
                            maxlength="5000"
                        />
                    </FormField>
                    <template v-if="!workOrder">
                        <FormField
                            id="team_id"
                            :label="t('workOrders.team')"
                            :error="form.errors.team_id"
                        >
                            <FormSelect
                                id="team_id"
                                v-model="form.team_id"
                                required
                                :placeholder="t('common.choose')"
                                :options="teams"
                                @change="form.technician_id = null"
                            />
                        </FormField>
                        <FormField
                            id="technician_id"
                            :label="t('roles.technician.short')"
                            :optional="optional"
                            :error="form.errors.technician_id"
                        >
                            <FormSelect
                                id="technician_id"
                                v-model="form.technician_id"
                                :placeholder="t('workOrders.assignLater')"
                                :options="technicians"
                                :disabled="technicians.length === 0"
                            />
                        </FormField>
                    </template>
                    <div class="flex gap-2 sm:col-span-2">
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            data-test="save-work-order"
                        >
                            <Spinner v-if="form.processing" />
                            {{ t('common.save') }}
                        </Button>
                        <Button variant="ghost" as-child>
                            <Link
                                :href="workOrder ? show(workOrder.id) : index()"
                            >
                                {{ t('common.cancel') }}
                            </Link>
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
