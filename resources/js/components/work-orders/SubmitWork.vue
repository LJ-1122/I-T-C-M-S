<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ImagePlus, Trash2 } from '@lucide/vue';
import { computed, ref, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import FormTextarea from '@/components/FormTextarea.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { PHOTO_TYPES, shrinkPhoto } from '@/lib/photos';
import { destroy, show } from '@/routes/photos';
import { submit } from '@/routes/work-orders';
import { store } from '@/routes/work-orders/photos';
import type { WorkOrderDetails, WorkOrderRound } from '@/types/work-orders';

/** Where the technician adds photos and notes, and sends the work for review. */
const props = defineProps<{
    workOrder: WorkOrderDetails;
    round: WorkOrderRound;
}>();

const { t } = useI18n();
const picker = useTemplateRef('picker');
const form = useForm<{ notes: string; photo?: string; work_order?: string }>({
    notes: '',
});
const upload = ref<{ done: number; total: number } | null>(null);
const uploadError = ref<string>();
const photoError = computed(() => uploadError.value ?? form.errors.photo);
const deleting = ref(false);
// One request at a time: a new visit would cancel the one that is running.
const busy = computed(
    () => upload.value !== null || deleting.value || form.processing,
);

/** One request per photo, so a weak connection loses one at most. */
async function addPhotos(event: Event) {
    const input = event.target as HTMLInputElement;
    const files = [...(input.files ?? [])];
    input.value = '';
    uploadError.value = undefined;
    form.clearErrors('photo');

    for (const [index, file] of files.entries()) {
        upload.value = { done: index + 1, total: files.length };
        const photo = await shrinkPhoto(file);
        const sent = await new Promise<boolean>((resolve) => {
            let saved = false;
            router.post(
                store(props.workOrder.id),
                { photo },
                {
                    preserveScroll: true,
                    preserveState: true,
                    onSuccess: () => (saved = true),
                    onError: (errors) => {
                        uploadError.value = errors.photo ?? errors.work_order;
                    },
                    onFinish: () => resolve(saved),
                },
            );
        });

        if (!sent) {
            uploadError.value ??= t('workOrders.photoFailed');

            break;
        }
    }

    upload.value = null;
}

function removePhoto(id: number) {
    deleting.value = true;
    router.delete(destroy(id), {
        preserveScroll: true,
        preserveState: true,
        onFinish: () => (deleting.value = false),
    });
}

function send() {
    form.transform((data) => ({
        ...data,
        version: props.workOrder.version,
    })).submit(submit(props.workOrder.id), { preserveScroll: true });
}
</script>

<template>
    <form class="grid gap-5" @submit.prevent="send">
        <div class="grid gap-2">
            <p class="text-sm font-medium">{{ t('workOrders.photos') }}</p>
            <ul class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                <li
                    v-for="(photo, index) in round.photos"
                    :key="photo"
                    class="relative"
                    data-test="photo"
                >
                    <img
                        :src="show.url(photo)"
                        :alt="
                            t('workOrders.photoNumber', { number: index + 1 })
                        "
                        class="aspect-square w-full rounded-lg border object-cover"
                    />
                    <button
                        type="button"
                        class="absolute end-1 top-1 rounded-md bg-background/90 p-2 text-destructive shadow-sm outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50"
                        :disabled="busy"
                        :aria-label="
                            t('workOrders.deletePhoto', { number: index + 1 })
                        "
                        @click="removePhoto(photo)"
                    >
                        <Trash2 class="size-4" aria-hidden="true" />
                    </button>
                </li>
                <li>
                    <button
                        type="button"
                        class="flex aspect-square w-full flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed p-2 text-center text-sm text-muted-foreground outline-none hover:bg-accent focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-60"
                        :disabled="busy"
                        :aria-describedby="
                            photoError ? 'photo-error' : undefined
                        "
                        data-test="add-photo"
                        @click="picker?.click()"
                    >
                        <Spinner v-if="upload" class="size-6" />
                        <ImagePlus v-else class="size-6" aria-hidden="true" />
                        <span aria-live="polite">
                            {{
                                upload
                                    ? t('workOrders.uploading', upload)
                                    : t('workOrders.addPhotos')
                            }}
                        </span>
                    </button>
                    <input
                        ref="picker"
                        type="file"
                        class="hidden"
                        multiple
                        tabindex="-1"
                        :accept="PHOTO_TYPES.join(',')"
                        :aria-label="t('workOrders.addPhotos')"
                        @change="addPhotos"
                    />
                </li>
            </ul>
            <InputError id="photo-error" :message="photoError" />
        </div>
        <FormField
            id="notes"
            :label="t('workOrders.notes')"
            :hint="t('workOrders.notesHint')"
            :error="form.errors.notes"
        >
            <FormTextarea
                id="notes"
                v-model="form.notes"
                required
                maxlength="5000"
            />
        </FormField>
        <Button
            type="submit"
            size="lg"
            class="w-full sm:w-fit"
            :disabled="busy"
            data-test="submit-work"
        >
            <Spinner v-if="form.processing" />
            {{ t('workOrders.submit') }}
        </Button>
    </form>
</template>
