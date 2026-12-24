<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import AppDialogContent from '@/components/AppDialogContent.vue';
import FormField from '@/components/FormField.vue';
import FormTextarea from '@/components/FormTextarea.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogFooter } from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import workOrderRoutes from '@/routes/work-orders';
import type { WorkOrderDetails } from '@/types/work-orders';

/** Approve, return or cancel. The last two need a reason. */
const props = defineProps<{
    workOrder: WorkOrderDetails;
}>();

const decision = defineModel<'approve' | 'return' | 'cancel' | null>({
    required: true,
});

const { t } = useI18n();
const form = useForm({ reason: '' });

const routes = {
    approve: workOrderRoutes.approve,
    return: workOrderRoutes.return,
    cancel: workOrderRoutes.cancel,
};
const kind = computed(() => decision.value ?? 'approve');

watch(decision, (opened) => {
    if (opened) {
        form.reset();
        form.clearErrors();
    }
});

function save() {
    form.transform((data) => ({
        ...data,
        version: props.workOrder.version,
    })).submit(routes[kind.value](props.workOrder.id), {
        preserveScroll: true,
        onSuccess: () => (decision.value = null),
        onError: (errors) => {
            if ('work_order' in errors) {
                decision.value = null;
            }
        },
    });
}
</script>

<template>
    <Dialog
        :open="decision !== null"
        @update:open="(isOpen) => !isOpen && (decision = null)"
    >
        <AppDialogContent
            :title="t(`workOrders.decisions.${kind}.title`)"
            :description="t(`workOrders.decisions.${kind}.description`)"
        >
            <form class="grid gap-4" @submit.prevent="save">
                <FormField
                    v-if="kind !== 'approve'"
                    id="reason"
                    :label="t('workOrders.reason')"
                    :error="form.errors.reason"
                >
                    <FormTextarea
                        id="reason"
                        v-model="form.reason"
                        required
                        maxlength="2000"
                    />
                </FormField>
                <DialogFooter>
                    <Button
                        type="submit"
                        :variant="kind === 'cancel' ? 'destructive' : 'default'"
                        :disabled="form.processing"
                        data-test="confirm-decision"
                    >
                        <Spinner v-if="form.processing" />
                        {{ t(`workOrders.decisions.${kind}.confirm`) }}
                    </Button>
                </DialogFooter>
            </form>
        </AppDialogContent>
    </Dialog>
</template>
