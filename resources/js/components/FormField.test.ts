import { describe, expect, it } from 'vite-plus/test';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { Input } from '@/components/ui/input';
import FormField from './FormField.vue';

const render = (texts: { hint?: string; error?: string }) =>
    renderToString(
        createSSRApp({
            render: () =>
                h(FormField, { id: 'email', label: 'Email', ...texts }, () =>
                    h(Input, { id: 'email' }),
                ),
        }),
    );

const input = (html: string) => html.match(/<input[^>]*>/)?.[0] ?? '';

describe('a form field', () => {
    it('links the input to its hint and its error', async () => {
        const html = await render({ hint: 'A hint', error: 'Wrong' });

        expect(input(html)).toContain('aria-invalid="true"');
        expect(input(html)).toContain(
            'aria-describedby="email-hint email-error"',
        );
        expect(html).toMatch(/id="email-hint"[^>]*>\s*A hint/);
        expect(html).toMatch(/id="email-error"[^>]*>\s*<p[^>]*>\s*Wrong/);
    });

    it('is not marked as wrong before the server says so', async () => {
        const html = await render({});

        expect(input(html)).not.toContain('aria-invalid=');
        expect(input(html)).not.toContain('aria-describedby=');
    });
});
