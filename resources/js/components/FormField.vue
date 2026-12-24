<script setup lang="ts">
import { Slot } from 'reka-ui';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

/**
 * A label, its input in the slot, a hint and the error from the server. The
 * input is linked to the hint and the error, so screen readers read them with it.
 */
const props = defineProps<{
    id: string;
    label: string;
    hint?: string;
    optional?: string;
    error?: string;
}>();

const describedBy = computed(
    () =>
        [props.hint && `${props.id}-hint`, props.error && `${props.id}-error`]
            .filter(Boolean)
            .join(' ') || undefined,
);
</script>

<template>
    <div class="grid content-start gap-2">
        <div class="flex items-center justify-between">
            <Label :for="id">
                {{ label }}
                <span v-if="optional" class="font-normal text-muted-foreground">
                    ({{ optional }})
                </span>
            </Label>
            <slot name="aside" />
        </div>
        <Slot
            :aria-describedby="describedBy"
            :aria-invalid="error ? true : undefined"
        >
            <slot />
        </Slot>
        <p v-if="hint" :id="`${id}-hint`" class="text-xs text-muted-foreground">
            {{ hint }}
        </p>
        <InputError :id="`${id}-error`" :message="error" />
    </div>
</template>
