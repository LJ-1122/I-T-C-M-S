<script setup lang="ts">
import { Form, Head, setLayoutProps, usePage } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import GoogleButton from '@/components/GoogleButton.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */
import { redirect } from '@/routes/google';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
/* @chisel-passkeys */
import PasskeyVerify from '@/components/PasskeyVerify.vue';
/* @end-chisel-passkeys */

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canUseGoogle: boolean;
}>();

const { t } = useI18n();
// Another page may send the user here with a reason, such as an expired temporary password.
const page = usePage();

watchEffect(() => {
    setLayoutProps({
        title: t('auth.login.title'),
        description: t('auth.login.description'),
    });
});
</script>

<template>
    <Head :title="t('auth.login.metaTitle')" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-success"
    >
        {{ status }}
    </div>

    <!-- @chisel-passkeys -->
    <PasskeyVerify>
        <template v-if="canUseGoogle" #default>
            <GoogleButton
                as="a"
                :href="redirect.url()"
                class="w-full"
                data-test="google-sign-in"
            >
                {{ t('auth.login.google') }}
            </GoogleButton>
            <InputError
                class="text-center"
                :message="page.props.errors.google"
            />
        </template>
    </PasskeyVerify>
    <!-- @end-chisel-passkeys -->

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <FormField
                id="email"
                :label="t('auth.login.emailLabel')"
                :error="errors.email ?? page.props.errors.email"
            >
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="email"
                    :placeholder="t('auth.login.emailPlaceholder')"
                />
            </FormField>

            <FormField
                id="password"
                :label="t('auth.login.passwordLabel')"
                :error="errors.password"
            >
                <template #aside>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
                        {{ t('auth.login.forgotPassword') }}
                    </TextLink>
                </template>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    :placeholder="t('auth.login.passwordPlaceholder')"
                />
            </FormField>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center gap-3">
                    <!-- Without its own name, it keeps the language of the first load. -->
                    <Checkbox
                        id="remember"
                        name="remember"
                        :tabindex="3"
                        :aria-label="t('auth.login.rememberMe')"
                    />
                    <span>{{ t('auth.login.rememberMe') }}</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                {{ t('auth.login.submit') }}
            </Button>
        </div>

        <!-- @chisel-registration -->
        <div class="text-center text-sm text-muted-foreground">
            {{ t('auth.login.noAccount') }}
            <TextLink :href="register()" :tabindex="5">{{
                t('auth.login.registerLink')
            }}</TextLink>
        </div>
        <!-- @end-chisel-registration -->
    </Form>
</template>
