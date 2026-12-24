<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import AppDialogContent from '@/components/AppDialogContent.vue';
import FormField from '@/components/FormField.vue';
import FormSelect from '@/components/FormSelect.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { assign, changeTeam } from '@/routes/work-orders';
import type {
    TeamWithTechnicians,
    WorkOrderDetails,
} from '@/types/work-orders';

/** Choose the technician and, for a Company Admin, the team. */
const props = defineProps<{
    workOrder: WorkOrderDetails;
    teams: TeamWithTechnicians[];
    canChangeTeam: boolean;
}>();

const isOpen = defineModel<boolean>('open', { required: true });

const { t } = useI18n();
const form = useForm<{ team_id: number; technician_id: number | null }>({
    team_id: props.workOrder.team_id,
    technician_id: null,
});

const movesTeam = computed(() => form.team_id !== props.workOrder.team_id);
// Work that nobody has yet moves to the other team first, and is assigned there.
const needsTechnician = computed(
    () => !movesTeam.value || props.workOrder.technician_id !== null,
);
const technicians = computed(
    () =>
        props.teams
            .find((team) => team.id === form.team_id)
            ?.technicians.filter(
                (person) => person.id !== props.workOrder.technician_id,
            ) ?? [],
);

watch(isOpen, (open) => {
    if (open) {
        form.clearErrors();
        form.team_id = props.workOrder.team_id;
        form.technician_id = null;
    }
});

function save() {
    form.transform((data) => ({
        ...data,
        version: props.workOrder.version,
    })).submit(
        movesTeam.value
            ? changeTeam(props.workOrder.id)
            : assign(props.workOrder.id),
        {
            preserveScroll: true,
            onSuccess: () => (isOpen.value = false),
            onError: (errors) => {
                // The page shows it, with the work order as it is now.
                if ('work_order' in errors) {
                    isOpen.value = false;
                }
            },
        },
    );
}
</script>

<template>
    <Dialog v-model:open="isOpen">
        <AppDialogContent
            :title="
                workOrder.technician_id
                    ? t('workOrders.reassign')
                    : t('workOrders.assign')
            "
            :description="
                workOrder.status === 'in_progress' ||
                workOrder.status === 'returned'
                    ? t('workOrders.reassignWarning')
                    : undefined
            "
        >
            <form class="grid gap-4" @submit.prevent="save">
                <FormField
                    v-if="canChangeTeam"
                    id="assign_team_id"
                    :label="t('workOrders.team')"
                    :error="form.errors.team_id"
                >
                    <FormSelect
                        id="assign_team_id"
                        v-model="form.team_id"
                        :options="teams"
                        @change="form.technician_id = null"
                    />
                </FormField>
                <FormField
                    v-if="needsTechnician"
                    id="assign_technician_id"
                    :label="t('roles.technician.short')"
                    :hint="
                        technicians.length === 0
                            ? t('workOrders.noOtherTechnician')
                            : undefined
                    "
                    :error="form.errors.technician_id"
                >
                    <FormSelect
                        id="assign_technician_id"
                        v-model="form.technician_id"
                        required
                        :placeholder="t('common.choose')"
                        :options="technicians"
                        :disabled="technicians.length === 0"
                    />
                </FormField>
                <p v-else class="text-sm text-muted-foreground">
                    {{ t('workOrders.moveFirst') }}
                </p>
                <DialogFooter>
                    <Button
                        type="submit"
                        :disabled="
                            form.processing ||
                            (needsTechnician && form.technician_id === null)
                        "
                        data-test="save-assignment"
                    >
                        <Spinner v-if="form.processing" />
                        {{
                            needsTechnician
                                ? t('workOrders.assign')
                                : t('workOrders.moveTeam')
                        }}
                    </Button>
                </DialogFooter>
            </form>
        </AppDialogContent>
    </Dialog>
</template>
