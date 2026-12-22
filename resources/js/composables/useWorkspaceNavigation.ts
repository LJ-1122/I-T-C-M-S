import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import dashboardRoutes from '@/routes/dashboard';
import type { CompanyRole } from '@/types';

export function useWorkspaceNavigation() {
    const page = usePage();

    // The server shares the signed-in user's own role, and only that one.
    const activeRole = computed<CompanyRole | null>(() => page.props.auth.role);

    function roleHref(role: CompanyRole) {
        switch (role) {
            case 'follow_up':
                return dashboardRoutes.followUp();
            case 'technician':
                return dashboardRoutes.technician();
            default:
                return dashboardRoutes.companyAdmin();
        }
    }

    return {
        activeRole,
        roleHref,
    };
}
