<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';

export interface SectionTabItem {
    key: string;
    label: string;
    icon?: LucideIcon;
    count?: number;
}

defineProps<{
    tabs: SectionTabItem[];
    modelValue: string;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();
</script>

<template>
    <div
        class="flex flex-wrap items-center gap-1.5 rounded-xl border border-border bg-muted/40 p-1.5"
        role="tablist"
    >
        <button
            v-for="tab in tabs"
            :key="tab.key"
            type="button"
            role="tab"
            :aria-selected="modelValue === tab.key"
            :data-test="`section-tab-${tab.key}`"
            class="inline-flex cursor-pointer items-center gap-2 rounded-lg px-3 py-1.5 text-xs font-medium transition-all sm:text-sm"
            :class="
                modelValue === tab.key
                    ? 'bg-background text-foreground shadow-xs ring-1 ring-border/70'
                    : 'text-muted-foreground hover:bg-background/60 hover:text-foreground'
            "
            @click="emit('update:modelValue', tab.key)"
        >
            <component :is="tab.icon" v-if="tab.icon" class="size-4 shrink-0" />
            <span>{{ tab.label }}</span>
            <Badge
                v-if="typeof tab.count === 'number'"
                variant="secondary"
                class="h-5 min-w-5 px-1.5 text-[11px]"
            >
                {{ tab.count }}
            </Badge>
        </button>
    </div>
</template>
