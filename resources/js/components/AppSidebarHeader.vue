<script setup lang="ts">
import { Building2, ClipboardCheck, Wrench } from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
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
        class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-sidebar-border/70 px-4 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-6"
    >
        <div class="flex min-w-0 items-center gap-2">
            <SidebarTrigger class="-ms-1" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <span
                v-if="activeRole"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border px-2.5 text-xs font-medium"
                data-test="current-role"
            >
                <component
                    :is="roleIcons[activeRole]"
                    class="size-3.5 shrink-0 text-primary"
                />
                <span class="hidden sm:inline">{{
                    t(`roles.${activeRole}.name`)
                }}</span>
            </span>

            <ThemeSwitcher compact />
            <LanguageSwitcher compact />
        </div>
    </header>
</template>
