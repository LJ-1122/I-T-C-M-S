<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Activity,
    BarChart3,
    Building2,
    CheckSquare,
    ClipboardCheck,
    ClipboardList,
    FileCheck2,
    Globe,
    History,
    LayoutDashboard,
    ListChecks,
    Send,
    ShieldCheck,
    Users,
    Wrench,
} from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { useLocale } from '@/composables/useLocale';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
import { home } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import type { NavItem } from '@/types';

const { t } = useI18n();
const { isRtl } = useLocale();
const page = usePage();
const { activeRole, activeTabQuery, isDemoRoute, roleHref } =
    useWorkspaceNavigation();

const isSettingsRoute = computed(() =>
    page.url.split('?')[0].startsWith('/settings'),
);

const roleNavItems = computed<NavItem[]>(() => [
    {
        title: t('roles.company_admin.name'),
        href: roleHref('company_admin'),
        icon: Building2,
        isActive:
            !isSettingsRoute.value && activeRole.value === 'company_admin',
    },
    {
        title: t('roles.follow_up.name'),
        href: roleHref('follow_up'),
        icon: ClipboardCheck,
        isActive: !isSettingsRoute.value && activeRole.value === 'follow_up',
    },
    {
        title: t('roles.technician.name'),
        href: roleHref('technician'),
        icon: Wrench,
        isActive: !isSettingsRoute.value && activeRole.value === 'technician',
    },
]);

const sectionNavItems = computed<NavItem[]>(() => {
    if (isSettingsRoute.value) {
        return [];
    }

    const currentTab = activeTabQuery.value;

    if (activeRole.value === 'follow_up') {
        const active = currentTab ?? 'overview';
        return [
            {
                title: t('followUpDashboard.sections.overview'),
                href: roleHref('follow_up', 'overview'),
                icon: LayoutDashboard,
                isActive: active === 'overview',
            },
            {
                title: t('followUpDashboard.sections.assignedOrders'),
                href: roleHref('follow_up', 'assigned'),
                icon: ClipboardList,
                isActive: active === 'assigned',
            },
            {
                title: t('followUpDashboard.sections.technicians'),
                href: roleHref('follow_up', 'technicians'),
                icon: Users,
                isActive: active === 'technicians',
            },
            {
                title: t('followUpDashboard.sections.review'),
                href: roleHref('follow_up', 'review'),
                icon: FileCheck2,
                isActive: active === 'review',
            },
            {
                title: t('followUpDashboard.sections.approvals'),
                href: roleHref('follow_up', 'approvals'),
                icon: CheckSquare,
                isActive: active === 'approvals',
            },
            {
                title: t('followUpDashboard.sections.progress'),
                href: roleHref('follow_up', 'progress'),
                icon: Activity,
                isActive: active === 'progress',
            },
        ];
    }

    if (activeRole.value === 'technician') {
        const active = currentTab ?? 'assigned';
        return [
            {
                title: t('technicianDashboard.sections.assigned'),
                href: roleHref('technician', 'assigned'),
                icon: ClipboardList,
                isActive: active === 'assigned',
            },
            {
                title: t('technicianDashboard.sections.details'),
                href: roleHref('technician', 'details'),
                icon: ListChecks,
                isActive: active === 'details',
            },
            {
                title: t('technicianDashboard.sections.status'),
                href: roleHref('technician', 'status'),
                icon: Activity,
                isActive: active === 'status',
            },
            {
                title: t('technicianDashboard.sections.submit'),
                href: roleHref('technician', 'submit'),
                icon: Send,
                isActive: active === 'submit',
            },
            {
                title: t('technicianDashboard.sections.history'),
                href: roleHref('technician', 'history'),
                icon: History,
                isActive: active === 'history',
            },
        ];
    }

    const active = currentTab ?? 'overview';
    return [
        {
            title: t('adminDashboard.sections.overview'),
            href: roleHref('company_admin', 'overview'),
            icon: LayoutDashboard,
            isActive: active === 'overview',
        },
        {
            title: t('adminDashboard.sections.company'),
            href: roleHref('company_admin', 'company'),
            icon: Building2,
            isActive: active === 'company',
        },
        {
            title: t('adminDashboard.sections.employees'),
            href: roleHref('company_admin', 'employees'),
            icon: Users,
            isActive: active === 'employees',
        },
        {
            title: t('adminDashboard.sections.workOrders'),
            href: roleHref('company_admin', 'work-orders'),
            icon: ClipboardList,
            isActive: active === 'work-orders',
        },
        {
            title: t('adminDashboard.sections.activity'),
            href: roleHref('company_admin', 'activity'),
            icon: Activity,
            isActive: active === 'activity',
        },
        {
            title: t('adminDashboard.sections.reports'),
            href: roleHref('company_admin', 'reports'),
            icon: BarChart3,
            isActive: active === 'reports',
        },
    ];
});
</script>

<template>
    <Sidebar
        :side="isRtl ? 'right' : 'left'"
        collapsible="icon"
        variant="inset"
    >
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="roleHref(activeRole)">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain
                :items="roleNavItems"
                :label="t('nav.roleWorkspaces')"
                exact-match
            />
            <SidebarSeparator v-if="sectionNavItems.length > 0" class="my-1" />
            <NavMain
                v-if="sectionNavItems.length > 0"
                :items="sectionNavItems"
                :label="t('nav.sections')"
            />
        </SidebarContent>

        <SidebarFooter>
            <SidebarGroup class="px-2 py-0">
                <SidebarGroupContent>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <SidebarMenuButton
                                as-child
                                :tooltip="t('nav.publicHome')"
                            >
                                <Link :href="home()">
                                    <Globe />
                                    <span>{{ t('nav.publicHome') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                        <SidebarMenuItem v-if="!isDemoRoute">
                            <SidebarMenuButton
                                as-child
                                :is-active="isSettingsRoute"
                                :tooltip="t('nav.settings')"
                            >
                                <Link :href="editProfile()">
                                    <ShieldCheck />
                                    <span>{{ t('nav.settings') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
