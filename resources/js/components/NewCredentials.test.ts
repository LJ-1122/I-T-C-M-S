import { describe, expect, it, vi } from 'vite-plus/test';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { i18n, syncI18nLocale } from '@/i18n';
import NewCredentials from './NewCredentials.vue';

vi.mock('@inertiajs/vue3', () => ({
    usePage: () => ({
        flash: {
            credentials: {
                name: 'Rami',
                email: 'rami@example.com',
                password: 'Temporary4Rami',
            },
        },
    }),
}));

const render = (props: { waiting?: string[] }) => {
    syncI18nLocale('en');

    return renderToString(
        createSSRApp({ render: () => h(NewCredentials, props) }).use(i18n),
    );
};

describe('a new temporary password', () => {
    // The platform owner's page does not get the emails of the companies.
    it('is shown on a page that does not know whose password still works', async () => {
        const html = await render({});

        expect(html).toContain('Rami');
        expect(html).toContain('value="Temporary4Rami"');
        expect(html).toContain('href="https://wa.me/?text=');
    });

    it('is shown while it still works', async () => {
        const html = await render({ waiting: ['rami@example.com'] });

        expect(html).toContain('value="Temporary4Rami"');
    });

    it('is gone once the person has chosen their own', async () => {
        const html = await render({ waiting: ['someone@example.com'] });

        expect(html).not.toContain('Temporary4Rami');
        expect(html).not.toContain('new-credentials');
    });
});
