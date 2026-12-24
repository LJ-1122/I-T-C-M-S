<script setup lang="ts">
import { X } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import {
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

/** The window of a dialog, with its close button in the user's language. */
defineProps<{
    title?: string;
    description?: string;
}>();

const { t } = useI18n();
</script>

<template>
    <DialogContent
        :show-close-button="false"
        class="max-h-[90svh] overflow-y-auto"
    >
        <DialogHeader v-if="title" class="pe-6 text-start sm:text-start">
            <DialogTitle>{{ title }}</DialogTitle>
            <DialogDescription v-if="description">
                {{ description }}
            </DialogDescription>
        </DialogHeader>
        <slot />
        <DialogClose
            class="absolute end-4 top-4 rounded-xs opacity-70 transition-opacity hover:opacity-100 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            :aria-label="t('common.close')"
        >
            <X class="size-4" aria-hidden="true" />
        </DialogClose>
    </DialogContent>
</template>
