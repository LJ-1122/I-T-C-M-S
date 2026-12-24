import { useLocale } from '@/composables/useLocale';

const TIME_ZONE = 'Asia/Amman';

// The server sends times in UTC. People read them in Amman time.
export function useDates() {
    const { locale } = useLocale();

    function format(
        value: string | null | undefined,
        options: Intl.DateTimeFormatOptions,
        timeZone = TIME_ZONE,
    ): string {
        if (!value) {
            return '—';
        }

        // Western digits in both languages, like the phone numbers on the page.
        return new Intl.DateTimeFormat(
            locale.value === 'ar' ? 'ar-JO-u-nu-latn' : 'en-GB',
            { timeZone, ...options },
        ).format(new Date(value));
    }

    return {
        dateTime: (value?: string | null) =>
            format(value, { dateStyle: 'medium', timeStyle: 'short' }),
        date: (value?: string | null) => format(value, { dateStyle: 'medium' }),
        // A date without a time, such as 2026-12-28, is the same day everywhere.
        day: (value?: string | null) =>
            format(value, { dateStyle: 'medium' }, 'UTC'),
    };
}
