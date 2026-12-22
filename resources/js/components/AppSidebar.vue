<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Globe, House, Settings } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { useLocale } from '@/composables/useLocale';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
import { dashboard, home } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import type { NavItem } from '@/types';

const { t } = useI18n();
const { isRtl } = useLocale();
const page = usePage();
const { activeRole, roleHref } = useWorkspaceNavigation();

const isSettingsRoute = computed(() =>
    page.url.split('?')[0].startsWith('/settings'),
);

// Only the signed-in user's own dashboard: the other ones would refuse them.
const mainItems = computed<NavItem[]>(() => {
    if (activeRole.value === null) {
        return [];
    }

    return [
        {
            title: t('nav.dashboard'),
            href: roleHref(activeRole.value),
            icon: House,
            isActive: !isSettingsRoute.value,
        },
    ];
});

const secondaryItems = computed<NavItem[]>(() => [
    {
        title: t('nav.publicHome'),
        href: home(),
        icon: Globe,
        isActive: false,
    },
    {
        title: t('nav.settings'),
        href: editProfile(),
        icon: Settings,
        isActive: isSettingsRoute.value,
    },
]);
</script>

<template>
    <Sidebar :side="isRtl ? 'right' : 'left'" collapsible="icon">
        <SidebarHeader class="pt-3">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        size="lg"
                        class="logo-on-navy text-lg group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:text-base hover:bg-transparent active:bg-transparent"
                        as-child
                    >
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarSeparator class="data-[orientation=horizontal]:w-auto" />

        <SidebarContent class="py-2">
            <NavMain :items="mainItems" />
            <NavMain :items="secondaryItems" class="mt-auto" />
        </SidebarContent>

        <SidebarSeparator class="data-[orientation=horizontal]:w-auto" />

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
