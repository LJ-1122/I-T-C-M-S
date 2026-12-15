<script setup lang="ts">
import {
    Building2,
    Check,
    ChevronsUpDown,
    ClipboardCheck,
    Wrench,
} from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useWorkspaceNavigation } from '@/composables/useWorkspaceNavigation';
import type { BreadcrumbItem } from '@/types';
import type { WorkspaceRole } from '@/types/itcms';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const { t } = useI18n();
const { activeRole, isDemoRoute, navigateToRole } = useWorkspaceNavigation();

const roleOptions = computed<
    Array<{
        key: WorkspaceRole;
        label: string;
        description: string;
        icon: typeof Building2;
    }>
>(() => [
    {
        key: 'company_admin',
        label: t('roles.company_admin.name'),
        description: t('roles.company_admin.description'),
        icon: Building2,
    },
    {
        key: 'follow_up',
        label: t('roles.follow_up.name'),
        description: t('roles.follow_up.description'),
        icon: ClipboardCheck,
    },
    {
        key: 'technician',
        label: t('roles.technician.name'),
        description: t('roles.technician.description'),
        icon: Wrench,
    },
]);

const currentRoleOption = computed(
    () =>
        roleOptions.value.find((item) => item.key === activeRole.value) ??
        roleOptions.value[0],
);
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
            <Badge
                v-if="isDemoRoute"
                variant="outline"
                class="hidden border-amber-300/80 bg-amber-50/80 text-amber-800 lg:inline-flex dark:border-amber-700/60 dark:bg-amber-950/40 dark:text-amber-300"
            >
                {{ t('common.demoBadge') }}
            </Badge>

            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        class="h-8 gap-1.5 px-2.5 text-xs font-medium"
                        data-test="role-switcher-trigger"
                    >
                        <component
                            :is="currentRoleOption.icon"
                            class="size-3.5 shrink-0 text-primary"
                        />
                        <span class="hidden sm:inline">{{
                            currentRoleOption.label
                        }}</span>
                        <ChevronsUpDown class="size-3 opacity-60" />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" class="w-72">
                    <DropdownMenuLabel class="text-xs text-muted-foreground">
                        {{ t('roles.switchRole') }}
                    </DropdownMenuLabel>
                    <DropdownMenuSeparator />
                    <DropdownMenuItem
                        v-for="option in roleOptions"
                        :key="option.key"
                        class="flex cursor-pointer items-start justify-between gap-2 py-2"
                        :data-test="`role-option-${option.key}`"
                        @select="navigateToRole(option.key)"
                    >
                        <div class="flex items-start gap-2.5">
                            <component
                                :is="option.icon"
                                class="mt-0.5 size-4 shrink-0 text-primary"
                            />
                            <div class="space-y-0.5">
                                <p class="text-xs font-medium">
                                    {{ option.label }}
                                </p>
                                <p class="text-[11px] text-muted-foreground">
                                    {{ option.description }}
                                </p>
                            </div>
                        </div>
                        <Check
                            v-if="activeRole === option.key"
                            class="mt-0.5 size-3.5 shrink-0 text-primary"
                        />
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>

            <ThemeSwitcher compact />
            <LanguageSwitcher compact />
        </div>
    </header>
</template>
