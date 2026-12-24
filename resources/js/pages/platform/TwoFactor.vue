<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import CopyField from '@/components/CopyField.vue';
import FormField from '@/components/FormField.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/platform/two-factor';

const props = defineProps<{
    /** Set on the first sign-in, when no authenticator app is connected yet. */
    setup: { qrCode: string; key: string } | null;
}>();

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: props.setup
            ? t('platform.twoFactor.setupTitle')
            : t('platform.twoFactor.title'),
        description: props.setup
            ? t('platform.twoFactor.setupDescription')
            : t('platform.twoFactor.description'),
    });
});
</script>

<template>
    <Head :title="t('platform.twoFactor.title')" />

    <Form
        v-bind="store.form()"
        reset-on-error
        v-slot="{ errors, processing }"
        class="grid gap-6"
    >
        <template v-if="setup">
            <!-- The server draws this SVG itself. A white edge keeps it readable in the dark theme. -->
            <div
                class="mx-auto rounded-lg bg-white p-3"
                role="img"
                :aria-label="t('platform.twoFactor.qrCode')"
                v-html="setup.qrCode"
            />
            <div class="grid gap-2">
                <p class="text-sm text-muted-foreground">
                    {{ t('platform.twoFactor.keyHint') }}
                </p>
                <CopyField
                    :label="t('platform.twoFactor.key')"
                    :value="setup.key"
                />
            </div>
        </template>

        <FormField
            id="code"
            :label="t('platform.twoFactor.code')"
            :error="errors.code"
        >
            <Input
                id="code"
                name="code"
                dir="ltr"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                required
                v-focus
                class="text-center text-lg tracking-widest"
            />
        </FormField>
        <Button type="submit" class="w-full" :disabled="processing">
            <Spinner v-if="processing" />
            {{ t('platform.twoFactor.submit') }}
        </Button>
    </Form>
</template>
