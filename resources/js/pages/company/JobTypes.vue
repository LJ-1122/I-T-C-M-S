<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Tags, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import AppDialogContent from '@/components/AppDialogContent.vue';
import FormField from '@/components/FormField.vue';
import InputError from '@/components/InputError.vue';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Dialog, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { destroy, store, update } from '@/routes/job-types';

type JobType = { id: number; name: string; work_orders_count: number };

defineProps<{
    jobTypes: JobType[];
}>();

const { t } = useI18n();

const editing = ref<JobType | null>(null);
const formOpen = ref(false);
const deleting = ref<JobType | null>(null);
const form = useForm({ name: '' });
const deleteForm = useForm<{ job_type?: string }>({});

function open(jobType: JobType | null) {
    editing.value = jobType;
    form.clearErrors();
    form.name = jobType?.name ?? '';
    formOpen.value = true;
}

function save() {
    form.submit(editing.value ? update(editing.value.id) : store(), {
        preserveScroll: true,
        onSuccess: () => (formOpen.value = false),
    });
}

function askToDelete(jobType: JobType) {
    deleteForm.clearErrors();
    deleting.value = jobType;
}

function remove() {
    if (deleting.value) {
        deleteForm.submit(destroy(deleting.value.id), {
            onSuccess: () => (deleting.value = null),
        });
    }
}
</script>

<template>
    <Head :title="t('jobTypes.title')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('nav.company')"
            :title="t('jobTypes.title')"
            :subtitle="t('jobTypes.subtitle')"
        >
            <template #actions>
                <Button data-test="add-job-type" @click="open(null)">
                    <Plus class="size-4" aria-hidden="true" />
                    {{ t('jobTypes.add') }}
                </Button>
            </template>
        </DashboardHeader>

        <DashboardEmptyState
            v-if="jobTypes.length === 0"
            :icon="Tags"
            :title="t('jobTypes.emptyTitle')"
            :description="t('jobTypes.emptyDescription')"
        />
        <Card v-else>
            <CardContent>
                <ul class="divide-y">
                    <li
                        v-for="jobType in jobTypes"
                        :key="jobType.id"
                        class="flex items-center justify-between gap-3 py-2 first:pt-0 last:pb-0"
                        data-test="job-type"
                    >
                        <div class="min-w-0">
                            <p class="font-medium">
                                <bdi>{{ jobType.name }}</bdi>
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{
                                    t('jobTypes.used', {
                                        count: jobType.work_orders_count,
                                    })
                                }}
                            </p>
                        </div>
                        <div class="flex shrink-0 gap-1">
                            <Button
                                variant="ghost"
                                size="icon"
                                :aria-label="
                                    t('jobTypes.renameFor', {
                                        name: jobType.name,
                                    })
                                "
                                :title="t('common.edit')"
                                @click="open(jobType)"
                            >
                                <Pencil class="size-4" aria-hidden="true" />
                            </Button>
                            <Button
                                v-if="jobType.work_orders_count === 0"
                                variant="ghost"
                                size="icon"
                                :aria-label="
                                    t('jobTypes.deleteFor', {
                                        name: jobType.name,
                                    })
                                "
                                :title="t('common.delete')"
                                @click="askToDelete(jobType)"
                            >
                                <Trash2 class="size-4" aria-hidden="true" />
                            </Button>
                        </div>
                    </li>
                </ul>
            </CardContent>
        </Card>

        <Dialog v-model:open="formOpen">
            <AppDialogContent
                :title="editing ? t('jobTypes.rename') : t('jobTypes.add')"
            >
                <form class="grid gap-4" @submit.prevent="save">
                    <FormField
                        id="name"
                        :label="t('jobTypes.name')"
                        :hint="t('jobTypes.example')"
                        :error="form.errors.name"
                    >
                        <Input
                            id="name"
                            v-model="form.name"
                            required
                            maxlength="100"
                            autocomplete="off"
                        />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            data-test="save-job-type"
                        >
                            <Spinner v-if="form.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </AppDialogContent>
        </Dialog>

        <Dialog
            :open="deleting !== null"
            @update:open="(isOpen) => !isOpen && (deleting = null)"
        >
            <AppDialogContent
                :title="t('jobTypes.delete')"
                :description="
                    t('teams.deleteQuestion', { name: deleting?.name ?? '' })
                "
            >
                <InputError :message="deleteForm.errors.job_type" />
                <DialogFooter>
                    <Button
                        variant="destructive"
                        :disabled="deleteForm.processing"
                        data-test="confirm-delete"
                        @click="remove"
                    >
                        {{ t('common.delete') }}
                    </Button>
                </DialogFooter>
            </AppDialogContent>
        </Dialog>
    </div>
</template>
