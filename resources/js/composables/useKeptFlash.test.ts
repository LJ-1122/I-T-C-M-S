import type { FlashData } from '@inertiajs/core';
import { describe, expect, it, vi } from 'vite-plus/test';
import { effectScope, nextTick, reactive } from 'vue';
import { useKeptFlash } from './useKeptFlash';

const page = vi.hoisted(() => ({ current: { flash: {} as FlashData } }));

vi.mock('@inertiajs/vue3', () => ({ usePage: () => page.current }));

describe('a value that the server sends once', () => {
    it('stays after the next request, until a newer one arrives', async () => {
        const link = (email: string) => ({ email, link: `/for/${email}` });
        page.current = reactive({ flash: { invitation: link('a') } });

        await effectScope().run(async () => {
            const invitation = useKeptFlash('invitation');
            expect(invitation.value?.email).toBe('a');

            page.current.flash = {};
            await nextTick();
            expect(invitation.value?.email).toBe('a');

            page.current.flash = { invitation: link('b') };
            await nextTick();
            expect(invitation.value?.email).toBe('b');
        });
    });
});
