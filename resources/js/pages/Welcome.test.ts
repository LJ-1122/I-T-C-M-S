import type { Page, PageProps, SharedPageProps } from '@inertiajs/core';
import { createInertiaApp } from '@inertiajs/vue3';
import { describe, expect, it } from 'vite-plus/test';
import { createSSRApp, h, type DefineComponent } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { i18n, syncI18nLocale, type SupportedLocale } from '@/i18n';
import type { User } from '@/types';
import Welcome from './Welcome.vue';

const user: User = {
    id: 1,
    name: 'Test User',
    email: 'user@example.com',
    email_verified_at: null,
    created_at: '',
    updated_at: '',
};

type Visit = {
    user?: User;
    whatsappNumber?: string | null;
    locale?: SupportedLocale;
};

// Renders the page to HTML the way Inertia's own server rendering does.
async function render(visit: Visit = {}): Promise<string> {
    const locale = visit.locale ?? 'en';
    const page = {
        component: 'Welcome',
        url: '/',
        version: null,
        flash: {},
        rescuedProps: [],
        props: {
            errors: {},
            name: 'TickLink',
            locale,
            supportedLocales: ['en', 'ar'],
            auth: { user: visit.user ?? null, role: null },
            sidebarOpen: true,
            whatsappNumber: visit.whatsappNumber ?? null,
        },
    } as unknown as Page<PageProps & SharedPageProps>;

    syncI18nLocale(locale);

    const { body } = await createInertiaApp({
        page,
        resolve: () => Welcome as unknown as DefineComponent,
        render: renderToString,
        setup: ({ App, props, plugin }) =>
            createSSRApp({ render: () => h(App, props) })
                .use(plugin)
                .use(i18n),
    });

    return body;
}

describe('the Welcome page', () => {
    it('offers a visitor to sign in or register a company', async () => {
        const html = await render();

        expect(html).toContain('href="/login"');
        expect(html).toContain('href="/register"');
        expect(html).not.toContain('href="/dashboard"');
    });

    it('offers a signed-in user only the dashboard', async () => {
        const html = await render({ user, whatsappNumber: '962700000000' });

        expect(html).toContain('href="/dashboard"');
        expect(html).not.toContain('href="/login"');
        expect(html).not.toContain('href="/register"');
        expect(html).not.toContain('wa.me');
    });

    it.each([
        [
            'en',
            'Hello, I would like an invitation link to register my company on TickLink.',
        ],
        ['ar', 'مرحبًا، أرغب في الحصول على رابط دعوة لتسجيل شركتي في TickLink.'],
    ] as const)(
        'opens a WhatsApp chat with a ready message in %s',
        async (locale, message) => {
            const html = await render({
                locale,
                whatsappNumber: '962700000000',
            });

            expect(html).toContain(
                `href="https://wa.me/962700000000?text=${encodeURIComponent(message)}"`,
            );
        },
    );

    it('hides the WhatsApp link when no number is set', async () => {
        expect(await render()).not.toContain('wa.me');
    });

    it.each([
        ['en', 'ar', 'العربية'],
        ['ar', 'en', 'English'],
    ] as const)(
        'offers the other language by its own name in %s',
        async (locale, other, name) => {
            expect(await render({ locale })).toContain(
                `<span lang="${other}">${name}</span>`,
            );
        },
    );

    it('shows the theme and language buttons without a menu', async () => {
        const html = await render();

        expect(html).toContain('data-test="theme-switcher"');
        expect(html).toContain('data-test="language-switcher"');
        expect(html).not.toContain('aria-haspopup');
    });

    it.each([
        ['a visitor', undefined],
        ['a signed-in user', user],
    ])('has a section behind every link for %s', async (_, visitor) => {
        const html = await render({ user: visitor });
        const targets = [...html.matchAll(/href="#([\w-]+)"/g)].map(
            (match) => match[1],
        );

        expect(targets).toContain('how-it-works');
        expect(targets).toContain('about');
        expect(targets.includes('contact')).toBe(!visitor);

        for (const target of targets) {
            expect(html).toContain(`id="${target}"`);
        }
    });

    it.each([
        [
            'en',
            [
                'Company Admin',
                'Follow-up Desk',
                'Technician',
                'Follow-up Desk',
                'Approved',
            ],
        ],
        [
            'ar',
            [
                'مدير الشركة',
                'مكتب المتابعة',
                'الفني الميداني',
                'مكتب المتابعة',
                'معتمد',
            ],
        ],
    ] as const)(
        'shows the work order steps in order in %s',
        async (locale, names) => {
            const list = (await render({ locale })).match(
                /<ol[^>]*>.*?<\/ol>/s,
            )?.[0];

            expect(
                [...(list ?? '').matchAll(/<strong[^>]*>([^<]*)</g)].map(
                    (match) => match[1],
                ),
            ).toEqual(names);
        },
    );
});
