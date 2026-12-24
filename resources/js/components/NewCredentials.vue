<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import CopyField from '@/components/CopyField.vue';
import { Button } from '@/components/ui/button';
import { useKeptFlash } from '@/composables/useKeptFlash';
import { login } from '@/routes';

/**
 * A new temporary password, with a button that sends it on WhatsApp. The server
 * cannot show it again, so it stays until the user leaves or it stops working.
 */
const props = defineProps<{
    /** The emails whose temporary password still works, on a page that knows them. */
    waiting?: string[];
}>();

const { t } = useI18n();

const newest = useKeptFlash('credentials');
const credentials = computed(() =>
    newest.value && props.waiting?.includes(newest.value.email) === false
        ? undefined
        : newest.value,
);
const signInUrl = computed(
    () =>
        new URL(
            login.url(),
            typeof window === 'undefined'
                ? 'http://localhost'
                : window.location.origin,
        ).href,
);
const whatsappHref = computed(() =>
    credentials.value
        ? `https://wa.me/?text=${encodeURIComponent(
              t('staff.whatsappMessage', {
                  link: signInUrl.value,
                  email: credentials.value.email,
                  password: credentials.value.password,
              }),
          )}`
        : '',
);

const box = useTemplateRef('box');

defineExpose({
    /** Move to the password, ready to be copied. */
    focus: () => box.value?.querySelector('input')?.focus(),
});
</script>

<template>
    <div
        v-if="credentials"
        ref="box"
        class="grid gap-3 rounded-lg bg-primary/10 p-4 dark:bg-primary/25"
        role="status"
        data-test="new-credentials"
    >
        <p class="text-sm font-medium">
            {{ t('staff.passwordReady', { name: credentials.name }) }}
        </p>
        <CopyField
            :label="t('staff.temporaryPassword')"
            :value="credentials.password"
        />
        <Button as-child class="w-full sm:w-fit">
            <a :href="whatsappHref" target="_blank" rel="noopener noreferrer">
                {{ t('platform.invitations.sendWhatsapp') }}
            </a>
        </Button>
    </div>
</template>
