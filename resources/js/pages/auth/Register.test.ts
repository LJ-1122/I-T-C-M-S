import type { Page, PageProps, SharedPageProps } from '@inertiajs/core';
import { createInertiaApp } from '@inertiajs/vue3';
import { describe, expect, it } from 'vite-plus/test';
import { createSSRApp, h, type DefineComponent } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { i18n, syncI18nLocale } from '@/i18n';
import Register from './Register.vue';

type Visit = {
    invitation?: { code: string; email: string | null } | null;
    invitationInvalid?: boolean;
};

// Renders the page to HTML the way Inertia's own server rendering does.
async function render(visit: Visit = {}): Promise<string> {
    const page = {
        component: 'auth/Register',
        url: '/register',
        version: null,
        flash: {},
        rescuedProps: [],
        props: {
            errors: {},
            name: 'TickLink',
            locale: 'en',
            supportedLocales: ['en', 'ar'],
            auth: { user: null, role: null },
            sidebarOpen: true,
            passwordRules: '',
            invitation: visit.invitation ?? null,
            invitationInvalid: visit.invitationInvalid ?? false,
        },
    } as unknown as Page<PageProps & SharedPageProps>;

    syncI18nLocale('en');

    const { body } = await createInertiaApp({
        page,
        resolve: () => Register as unknown as DefineComponent,
        render: renderToString,
        setup: ({ App, props, plugin }) =>
            createSSRApp({ render: () => h(App, props) })
                .use(plugin)
                .use(i18n)
                .directive('focus', {}),
    });

    return body;
}

const input = (html: string, name: string) =>
    html.match(new RegExp(`<input[^>]*name="${name}"[^>]*>`))?.[0] ?? '';

describe('the registration page', () => {
    it('asks for the invitation code when it is opened without a link', async () => {
        const html = await render();

        expect(input(html, 'invitation_code')).toContain('type="text"');
        expect(input(html, 'email')).not.toContain('readonly');
        expect(html).not.toContain('data-test="invitation-notice"');
    });

    it('fills in the code and locks the email of an invitation link', async () => {
        const html = await render({
            invitation: { code: 'ABCD-EFGH', email: 'owner@example.com' },
        });

        expect(input(html, 'invitation_code')).toContain('type="hidden"');
        expect(input(html, 'invitation_code')).toContain('value="ABCD-EFGH"');
        expect(input(html, 'email')).toContain('value="owner@example.com"');
        expect(input(html, 'email')).toContain('readonly');
        expect(html).toContain('data-test="invitation-notice"');
    });

    it('lets the email be typed when the invitation has none', async () => {
        const html = await render({
            invitation: { code: 'ABCD-EFGH', email: null },
        });

        expect(input(html, 'invitation_code')).toContain('type="hidden"');
        expect(input(html, 'email')).not.toContain('readonly');
    });

    it('shows no form for a link that does not work', async () => {
        const html = await render({ invitationInvalid: true });

        expect(html).not.toContain('<form');
        expect(html).toContain('Back to home');
        expect(html).toContain('href="/login"');
    });
});
