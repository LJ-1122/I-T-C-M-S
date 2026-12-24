<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';

defineOptions({ inheritAttrs: false });

const model = defineModel<string | number | null>();

/** The browser's own list: it opens as a full picker on phones. */
defineProps<{
    placeholder?: string;
    options: { id: string | number; name: string }[];
}>();
</script>

<template>
    <div class="relative">
        <select
            v-bind="$attrs"
            v-model="model"
            class="h-9 w-full min-w-0 appearance-none rounded-md border border-input bg-transparent ps-3 pe-9 text-base shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-destructive/20 md:text-sm dark:bg-input/30 dark:aria-invalid:ring-destructive/40 [&>option]:bg-background [&>option]:text-foreground"
        >
            <option v-if="placeholder !== undefined" :value="null">
                {{ placeholder }}
            </option>
            <option
                v-for="option in options"
                :key="option.id"
                :value="option.id"
            >
                {{ option.name }}
            </option>
        </select>
        <ChevronDown
            class="pointer-events-none absolute inset-y-0 end-3 my-auto size-4 text-muted-foreground"
            aria-hidden="true"
        />
    </div>
</template>
