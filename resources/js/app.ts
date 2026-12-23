import { createInertiaApp, router } from '@inertiajs/vue3';
import type { DefineComponent } from 'vue';
import { initializeTheme } from '@/composables/useAppearance';
import { i18n, syncI18nLocale } from '@/i18n';
import { loadLayout } from '@/layouts';
import { initializeFlashToast } from '@/lib/flashToast';

const pages = import.meta.glob<{ default: DefineComponent }>(
    './pages/**/*.vue',
);

const layouts: Record<string, Awaited<ReturnType<typeof loadLayout>>> = {};

const appName = import.meta.env.VITE_APP_NAME || 'TickLink';

function initializeLocaleSync(): void {
    router.on('success', (event) => {
        syncI18nLocale(event.detail.page.props.locale);
    });

    router.on('navigate', (event) => {
        syncI18nLocale(event.detail.page.props.locale);
    });
}

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    // Each layout is loaded with the first page that needs it, so visitors do
    // not download the dashboard.
    resolve: async (name) => {
        const [page, layout] = await Promise.all([
            pages[`./pages/${name}.vue`](),
            loadLayout(name),
        ]);

        layouts[name] = layout;

        return page.default;
    },
    layout: (name) => layouts[name],
    withApp: (app, { page }) => {
        syncI18nLocale(page.props.locale);
        app.use(i18n);
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#00A9FF',
    },
});

// This will keep Vue I18n and HTML lang/dir synchronized with Inertia responses...
initializeLocaleSync();

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
