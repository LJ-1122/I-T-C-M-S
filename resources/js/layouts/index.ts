/** The layout of a page, or null for a page that has its own. */
export async function loadLayout(name: string) {
    if (name === 'Welcome') {
        return null;
    }

    // The owner signs in on the same kind of page as everyone else.
    if (
        name.startsWith('auth/') ||
        name === 'platform/Login' ||
        name === 'platform/TwoFactor'
    ) {
        return (await import('./AuthLayout.vue')).default;
    }

    if (name.startsWith('platform/')) {
        return (await import('./PlatformLayout.vue')).default;
    }

    const app = import('./AppLayout.vue');

    if (name.startsWith('settings/')) {
        const settings = import('./settings/Layout.vue');

        return [(await app).default, (await settings).default];
    }

    return (await app).default;
}
