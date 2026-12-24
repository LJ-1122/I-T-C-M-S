<script setup lang="ts">
import { Check, Copy } from '@lucide/vue';
import { useClipboard } from '@vueuse/core';
import { useI18n } from 'vue-i18n';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

defineProps<{
    label: string;
    value: string;
}>();

const { t } = useI18n();
// The older method also works where the browser hides the clipboard, such as plain HTTP.
const { copy, copied } = useClipboard({ legacy: true });
</script>

<template>
    <div class="flex gap-2">
        <Input
            :model-value="value"
            :aria-label="label"
            readonly
            dir="ltr"
            class="font-mono text-sm"
            data-test="copy-value"
            @focus="($event.target as HTMLInputElement).select()"
        />
        <Button type="button" variant="outline" @click="copy(value)">
            <component
                :is="copied ? Check : Copy"
                class="size-4"
                aria-hidden="true"
            />
            <span aria-live="polite">
                {{ copied ? t('common.copied') : t('common.copy') }}
            </span>
        </Button>
    </div>
</template>
