import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import dashboardRoutes from '@/routes/dashboard';
import demoRoutes from '@/routes/demo';
import type { WorkspaceRole } from '@/types/itcms';

export function useWorkspaceNavigation() {
    const page = usePage();

    const isDemoRoute = computed<boolean>(() => {
        const current = page.url.split('?')[0];
        return current.startsWith('/demo') || !page.props.auth?.user;
    });

    const activeRole = computed<WorkspaceRole>(() => {
        const path = page.url.split('?')[0];
        if (path.includes('follow-up')) {
            return 'follow_up';
        }
        if (path.includes('technician')) {
            return 'technician';
        }
        return 'company_admin';
    });

    const activeTabQuery = computed<string | null>(() => {
        const queryIndex = page.url.indexOf('?');
        if (queryIndex === -1) {
            return null;
        }
        const params = new URLSearchParams(page.url.slice(queryIndex + 1));
        return params.get('tab');
    });

    function roleHref(role: WorkspaceRole, tab?: string) {
        const options = tab ? { query: { tab } } : undefined;

        if (isDemoRoute.value) {
            switch (role) {
                case 'follow_up':
                    return demoRoutes.followUp(options);
                case 'technician':
                    return demoRoutes.technician(options);
                default:
                    return demoRoutes.companyAdmin(options);
            }
        }

        switch (role) {
            case 'follow_up':
                return dashboardRoutes.followUp(options);
            case 'technician':
                return dashboardRoutes.technician(options);
            default:
                return dashboardRoutes.companyAdmin(options);
        }
    }

    function navigateToRole(role: WorkspaceRole, tab?: string): void {
        router.visit(roleHref(role, tab).url, {
            preserveScroll: true,
        });
    }

    return {
        isDemoRoute,
        activeRole,
        activeTabQuery,
        roleHref,
        navigateToRole,
    };
}
