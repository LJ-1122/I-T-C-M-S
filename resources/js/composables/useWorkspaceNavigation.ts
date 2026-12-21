import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import dashboardRoutes from '@/routes/dashboard';
import type { CompanyRole } from '@/types';

export function useWorkspaceNavigation() {
    const page = usePage();

    // The server shares the signed-in user's own role, and only that one.
    const activeRole = computed<CompanyRole | null>(() => page.props.auth.role);

    const activeTabQuery = computed<string | null>(() => {
        const queryIndex = page.url.indexOf('?');
        if (queryIndex === -1) {
            return null;
        }
        const params = new URLSearchParams(page.url.slice(queryIndex + 1));
        return params.get('tab');
    });

    function roleHref(role: CompanyRole, tab?: string) {
        const options = tab ? { query: { tab } } : undefined;

        switch (role) {
            case 'follow_up':
                return dashboardRoutes.followUp(options);
            case 'technician':
                return dashboardRoutes.technician(options);
            default:
                return dashboardRoutes.companyAdmin(options);
        }
    }

    return {
        activeRole,
        activeTabQuery,
        roleHref,
    };
}
