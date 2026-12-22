<script setup lang="ts">
defineProps<{
    eyebrow: string;
    title: string;
    subtitle: string;
}>();
</script>

<template>
    <div
        class="flex flex-col gap-4 border-b border-border/70 pb-5 sm:flex-row sm:items-end sm:justify-between"
    >
        <div class="space-y-1">
            <p
                class="text-xs font-semibold tracking-wider text-highlight uppercase"
            >
                {{ eyebrow }}
            </p>
            <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                {{ title }}
            </h1>
            <p class="max-w-3xl text-sm text-muted-foreground">
                {{ subtitle }}
            </p>
        </div>

        <div v-if="$slots.actions" class="flex flex-wrap items-center gap-2">
            <slot name="actions" />
        </div>
    </div>
</template>
