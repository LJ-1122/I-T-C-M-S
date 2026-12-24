<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Building2, ClipboardCheck, Wrench } from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
import { dashboard } from '@/routes';
import type { BreadcrumbItem, CompanyRole } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const { t } = useI18n();
const { activeRole } = useWorkspaceNavigation();

const roleIcons: Record<CompanyRole, LucideIcon> = {
    company_admin: Building2,
    follow_up: ClipboardCheck,
    technician: Wrench,
};
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center justify-between gap-3 border-b bg-card px-4 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-6"
    >
        <div class="flex min-w-0 items-center gap-2">
            <SidebarTrigger
                class="-ms-1"
                :aria-label="t('common.toggleSidebar')"
            />
            <!-- Only the icon fits on the narrowest phones -->
            <Link
                :href="dashboard()"
                class="flex rounded-md outline-none focus-visible:ring-2 focus-visible:ring-ring md:hidden max-[359px]:[&_svg+svg]:hidden"
            >
                <AppLogo />
            </Link>
            <Breadcrumbs
                v-if="breadcrumbs.length > 0"
                :breadcrumbs="breadcrumbs"
                class="hidden md:block"
            />
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <span
                v-if="activeRole"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border px-2.5 text-xs font-medium"
                data-test="current-role"
            >
                <component
                    :is="roleIcons[activeRole]"
                    class="size-3.5 shrink-0 text-highlight"
                />
                <span class="sr-only sm:not-sr-only">{{
                    t(`roles.${activeRole}.name`)
                }}</span>
            </span>

            <ThemeSwitcher />
            <LanguageSwitcher />
        </div>
    </header>
</template>
