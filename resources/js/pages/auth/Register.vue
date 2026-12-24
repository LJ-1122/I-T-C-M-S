<script setup lang="ts">
import { Form, Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { home, login } from '@/routes';
import { store } from '@/routes/register';

const props = defineProps<{
    passwordRules: string;
    /** Set when the page was opened from a working invitation link. */
    invitation: { code: string; email: string | null } | null;
    invitationInvalid: boolean;
}>();

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: props.invitationInvalid
            ? t('auth.register.invalidLinkTitle')
            : t('auth.register.title'),
        description: props.invitationInvalid
            ? t('auth.register.invalidLinkDescription')
            : t('auth.register.description'),
    });
});
</script>

<template>
    <Head :title="t('auth.register.metaTitle')" />

    <div v-if="invitationInvalid" class="flex flex-col gap-6">
        <Button class="w-full" as-child>
            <Link :href="home()">{{ t('auth.register.backHome') }}</Link>
        </Button>

        <p class="text-center text-sm text-muted-foreground">
            {{ t('auth.register.alreadyRegistered') }}
            <TextLink :href="login()">
                {{ t('auth.register.loginLink') }}
            </TextLink>
        </p>
    </div>

    <Form
        v-else
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div v-if="invitation" class="grid gap-2">
                <p
                    class="rounded-lg bg-primary/10 p-3 text-sm font-medium text-foreground dark:bg-primary/25"
                    data-test="invitation-notice"
                >
                    {{ t('auth.register.invitedNotice') }}
                </p>
                <input
                    type="hidden"
                    name="invitation_code"
                    :value="invitation.code"
                />
                <InputError :message="errors.invitation_code" />
            </div>

            <FormField
                v-else
                id="invitation_code"
                :label="t('auth.register.invitationCodeLabel')"
                :hint="t('auth.register.invitationCodeHint')"
                :error="errors.invitation_code"
            >
                <Input
                    id="invitation_code"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    dir="ltr"
                    autocomplete="off"
                    autocapitalize="characters"
                    spellcheck="false"
                    name="invitation_code"
                    :placeholder="t('auth.register.invitationCodePlaceholder')"
                />
            </FormField>

            <h2 class="text-sm font-semibold">
                {{ t('auth.register.companySectionTitle') }}
            </h2>

            <FormField
                id="company_name"
                :label="t('auth.register.companyNameLabel')"
                :error="errors.company_name"
            >
                <Input
                    id="company_name"
                    type="text"
                    required
                    :tabindex="2"
                    autocomplete="organization"
                    name="company_name"
                    :placeholder="t('auth.register.companyNamePlaceholder')"
                />
            </FormField>

            <FormField
                id="legal_name"
                :label="t('auth.register.legalNameLabel')"
                :optional="t('auth.register.optional')"
                :error="errors.legal_name"
            >
                <Input
                    id="legal_name"
                    type="text"
                    :tabindex="3"
                    autocomplete="off"
                    name="legal_name"
                    :placeholder="t('auth.register.legalNamePlaceholder')"
                />
            </FormField>

            <FormField
                id="company_email"
                :label="t('auth.register.companyEmailLabel')"
                :optional="t('auth.register.optional')"
                :error="errors.company_email"
            >
                <Input
                    id="company_email"
                    type="email"
                    :tabindex="4"
                    dir="ltr"
                    autocomplete="off"
                    name="company_email"
                    :placeholder="t('auth.register.companyEmailPlaceholder')"
                />
            </FormField>

            <FormField
                id="company_phone"
                :label="t('auth.register.companyPhoneLabel')"
                :optional="t('auth.register.optional')"
                :error="errors.company_phone"
            >
                <Input
                    id="company_phone"
                    type="tel"
                    :tabindex="5"
                    dir="ltr"
                    autocomplete="tel"
                    name="company_phone"
                    :placeholder="t('auth.register.companyPhonePlaceholder')"
                />
            </FormField>

            <h2 class="text-sm font-semibold">
                {{ t('auth.register.adminSectionTitle') }}
            </h2>

            <FormField
                id="name"
                :label="t('auth.register.adminNameLabel')"
                :error="errors.name"
            >
                <Input
                    id="name"
                    type="text"
                    required
                    :tabindex="6"
                    autocomplete="name"
                    name="name"
                    :placeholder="t('auth.register.adminNamePlaceholder')"
                />
            </FormField>

            <FormField
                id="email"
                :label="t('auth.register.emailLabel')"
                :hint="
                    invitation?.email
                        ? t('auth.register.invitedEmailHint')
                        : undefined
                "
                :error="errors.email"
            >
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="7"
                    dir="ltr"
                    autocomplete="email"
                    name="email"
                    :placeholder="t('auth.register.emailPlaceholder')"
                    :default-value="invitation?.email ?? undefined"
                    :readonly="Boolean(invitation?.email)"
                    class="read-only:bg-muted read-only:text-muted-foreground"
                />
            </FormField>

            <FormField
                id="password"
                :label="t('auth.register.passwordLabel')"
                :hint="t('auth.passwordHint')"
                :error="errors.password"
            >
                <PasswordInput
                    id="password"
                    required
                    :tabindex="8"
                    autocomplete="new-password"
                    name="password"
                    :placeholder="t('auth.register.passwordPlaceholder')"
                    :passwordrules="passwordRules"
                />
            </FormField>

            <FormField
                id="password_confirmation"
                :label="t('auth.register.confirmPasswordLabel')"
                :error="errors.password_confirmation"
            >
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="9"
                    autocomplete="new-password"
                    name="password_confirmation"
                    :placeholder="t('auth.register.confirmPasswordPlaceholder')"
                    :passwordrules="passwordRules"
                />
            </FormField>

            <Button
                type="submit"
                class="mt-2 w-full"
                tabindex="10"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                {{ t('auth.register.submit') }}
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            {{ t('auth.register.alreadyRegistered') }}
            <TextLink
                :href="login()"
                class="underline underline-offset-4"
                :tabindex="11"
                >{{ t('auth.register.loginLink') }}</TextLink
            >
        </div>
    </Form>
</template>
