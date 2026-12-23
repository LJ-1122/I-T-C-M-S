/** The layout of a page, or null for a page that has its own. */
export async function loadLayout(name: string) {
    if (name === 'Welcome') {
        return null;
    }

    if (name.startsWith('auth/')) {
        return (await import('./AuthLayout.vue')).default;
    }

    const app = import('./AppLayout.vue');

    if (name.startsWith('settings/')) {
        const settings = import('./settings/Layout.vue');

        return [(await app).default, (await settings).default];
    }

    return (await app).default;
}
