<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { ChevronsUpDown } from '@lucide/vue';
import { computed } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import UserInfo from '@/components/UserInfo.vue';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { useLocale } from '@/composables/useLocale';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
import { DEMO_PERSONAS, pickText } from '@/data/itcmsDemo';
import type { User } from '@/types';

const page = usePage();
const { isMobile, state } = useSidebar();
const { isRtl, locale } = useLocale();
const { activeRole } = useWorkspaceNavigation();

const isAuthenticated = computed(() => Boolean(page.props.auth?.user));

const displayUser = computed<User>(() => {
    if (page.props.auth?.user) {
        return page.props.auth.user;
    }

    const persona = DEMO_PERSONAS[activeRole.value];

    return {
        id: 0,
        name: pickText(persona.name, locale.value),
        email: persona.email,
        email_verified_at: null,
        created_at: '',
        updated_at: '',
    };
});
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        size="lg"
                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                        data-test="sidebar-menu-button"
                    >
                        <UserInfo :user="displayUser" />
                        <ChevronsUpDown class="ms-auto size-4" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>
                <DropdownMenuContent
                    class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                    :side="
                        isMobile
                            ? 'bottom'
                            : state === 'collapsed'
                              ? isRtl
                                  ? 'left'
                                  : 'right'
                              : 'bottom'
                    "
                    align="end"
                    :side-offset="4"
                >
                    <UserMenuContent
                        :user="displayUser"
                        :is-demo="!isAuthenticated"
                    />
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>
