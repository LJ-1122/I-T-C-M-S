<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import type { NavItem } from '@/types';

const props = withDefaults(
    defineProps<{
        items: NavItem[];
        label?: string;
        exactMatch?: boolean;
    }>(),
    {
        label: undefined,
        exactMatch: false,
    },
);

const { isCurrentUrl } = useCurrentUrl();

function checkActive(item: NavItem): boolean {
    if (typeof item.isActive === 'boolean') {
        return item.isActive;
    }

    return isCurrentUrl(item.href, undefined, !props.exactMatch);
}
</script>

<template>
    <SidebarGroup class="px-2 py-1">
        <SidebarGroupLabel v-if="label">{{ label }}</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="checkActive(item)"
                    :tooltip="item.title"
                >
                    <Link :href="item.href" preserve-scroll>
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
