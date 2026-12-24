import type { Page, PageProps, SharedPageProps } from '@inertiajs/core';
import { createInertiaApp } from '@inertiajs/vue3';
import { describe, expect, it } from 'vite-plus/test';
import { createSSRApp, h, type DefineComponent } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { i18n, syncI18nLocale } from '@/i18n';
import Login from './Login.vue';

type Visit = {
    canUseGoogle?: boolean;
    errors?: Record<string, string>;
};

// Renders the page to HTML the way Inertia's own server rendering does.
async function render(visit: Visit = {}): Promise<string> {
    const page = {
        component: 'auth/Login',
        url: '/login',
        version: null,
        flash: {},
        rescuedProps: [],
        props: {
            errors: visit.errors ?? {},
            name: 'TickLink',
            locale: 'en',
            supportedLocales: ['en', 'ar'],
            auth: { user: null, role: null },
            sidebarOpen: true,
            canResetPassword: true,
            canUseGoogle: visit.canUseGoogle ?? false,
        },
    } as unknown as Page<PageProps & SharedPageProps>;

    syncI18nLocale('en');

    const { body } = await createInertiaApp({
        page,
        resolve: () => Login as unknown as DefineComponent,
        render: renderToString,
        setup: ({ App, props, plugin }) =>
            createSSRApp({ render: () => h(App, props) })
                .use(plugin)
                .use(i18n)
                .directive('focus', {}),
    });

    return body;
}

describe('the sign-in page', () => {
    it('offers Google only when it is set up', async () => {
        expect(await render()).not.toContain('Sign in with Google');

        // A plain link, because the browser has to leave the app.
        expect(await render({ canUseGoogle: true })).toMatch(
            /<a[^>]*href="\/auth\/google"/,
        );
    });

    it('says why the user was sent here', async () => {
        const html = await render({
            canUseGoogle: true,
            errors: {
                email: 'Your temporary password has expired.',
                google: 'Google did not confirm your account.',
            },
        });

        expect(html).toContain('Your temporary password has expired.');
        expect(html).toContain('Google did not confirm your account.');
    });
});
