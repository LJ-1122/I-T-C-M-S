<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { update } from '@/routes/temporary-password';

defineProps<{
    passwordRules: string;
}>();

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: t('auth.temporaryPassword.title'),
        description: t('auth.temporaryPassword.description'),
    });
});
</script>

<template>
    <Head :title="t('auth.temporaryPassword.title')" />

    <Form
        v-bind="update.form()"
        :reset-on-error="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="grid gap-6"
    >
        <FormField
            id="password"
            :label="t('auth.newPassword')"
            :hint="t('auth.passwordHint')"
            :error="errors.password"
        >
            <PasswordInput
                id="password"
                name="password"
                required
                autofocus
                autocomplete="new-password"
                :passwordrules="passwordRules"
            />
        </FormField>
        <FormField
            id="password_confirmation"
            :label="t('auth.confirmNewPassword')"
        >
            <PasswordInput
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
                :passwordrules="passwordRules"
            />
        </FormField>
        <Button
            type="submit"
            class="w-full"
            :disabled="processing"
            data-test="save-password"
        >
            <Spinner v-if="processing" />
            {{ t('auth.resetPassword.submit') }}
        </Button>
        <TextLink
            :href="logout()"
            as="button"
            class="mx-auto text-sm"
            type="button"
        >
            {{ t('nav.logOut') }}
        </TextLink>
    </Form>
</template>
