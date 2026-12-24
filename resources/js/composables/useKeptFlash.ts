import type { FlashData } from '@inertiajs/core';
import { usePage } from '@inertiajs/vue3';
import { shallowRef, watch } from 'vue';

/**
 * A value that the server sends only once. Any next request, such as a language
 * switch, clears it from the page, so this keeps it until the user leaves.
 */
export function useKeptFlash<Key extends keyof FlashData>(key: Key) {
    const page = usePage();
    const kept = shallowRef<FlashData[Key]>();

    watch(
        () => page.flash[key],
        (value) => {
            if (value) {
                kept.value = value;
            }
        },
        { immediate: true },
    );

    return kept;
}
