import { describe, expect, it } from 'vite-plus/test';
import { loadLayout } from './index';
import AppLayout from './AppLayout.vue';
import AuthLayout from './AuthLayout.vue';
import SettingsLayout from './settings/Layout.vue';

describe('the layout of a page', () => {
    it.each([
        ['Welcome', null],
        ['auth/Login', AuthLayout],
        ['dashboards/Technician', AppLayout],
        ['settings/Profile', [AppLayout, SettingsLayout]],
    ])('is right for %s', async (name, layout) => {
        expect(await loadLayout(name)).toEqual(layout);
    });
});
