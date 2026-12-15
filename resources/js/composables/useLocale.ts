import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import {
    getLocaleDirection,
    normalizeLocale,
    SUPPORTED_LOCALES,
    syncI18nLocale,
    type SupportedLocale,
    type TextDirection,
} from '@/i18n';
import { update as updateLocale } from '@/routes/locale';

const isSwitching = ref(false);

export function useLocale() {
    const page = usePage();
    const { locale: i18nLocale } = useI18n();

    const locale = computed<SupportedLocale>(() =>
        normalizeLocale(page.props.locale ?? i18nLocale.value),
    );

    const supportedLocales = computed<SupportedLocale[]>(() => {
        const raw = page.props.supportedLocales;

        if (Array.isArray(raw) && raw.length > 0) {
            return raw.map((item) => normalizeLocale(item));
        }

        return [...SUPPORTED_LOCALES];
    });

    const dir = computed<TextDirection>(() => getLocaleDirection(locale.value));

    const isRtl = computed<boolean>(() => dir.value === 'rtl');

    function setLocale(nextLocale: SupportedLocale): void {
        if (nextLocale === locale.value || isSwitching.value) {
            return;
        }

        router.post(
            updateLocale.url(),
            { locale: nextLocale },
            {
                preserveScroll: true,
                preserveState: true,
                onStart: () => {
                    isSwitching.value = true;
                },
                onSuccess: () => {
                    syncI18nLocale(nextLocale);
                },
                onFinish: () => {
                    isSwitching.value = false;
                },
            },
        );
    }

    return {
        locale,
        supportedLocales,
        dir,
        isRtl,
        isSwitching,
        setLocale,
    };
}
