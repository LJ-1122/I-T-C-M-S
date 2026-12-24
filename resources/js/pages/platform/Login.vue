<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/platform/login';

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: t('platform.login.title'),
        description: t('platform.login.description'),
    });
});
</script>

<template>
    <Head :title="t('platform.login.title')" />

    <Form
        v-bind="store.form()"
        :reset-on-error="['password']"
        v-slot="{ errors, processing }"
        class="grid gap-6"
    >
        <FormField
            id="email"
            :label="t('auth.login.emailLabel')"
            :error="errors.email"
        >
            <Input
                id="email"
                type="email"
                name="email"
                dir="ltr"
                required
                v-focus
                autocomplete="username"
            />
        </FormField>
        <FormField
            id="password"
            :label="t('auth.login.passwordLabel')"
            :error="errors.password"
        >
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
            />
        </FormField>
        <Button type="submit" class="w-full" :disabled="processing">
            <Spinner v-if="processing" />
            {{ t('platform.login.submit') }}
        </Button>
    </Form>
</template>
