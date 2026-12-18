<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: t('auth.register.title'),
        description: t('auth.register.description'),
    });
});
</script>

<template>
    <Head :title="t('auth.register.metaTitle')" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="invitation_code">
                    {{ t('auth.register.invitationCodeLabel') }}
                </Label>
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
                    aria-describedby="invitation_code_hint"
                />
                <p
                    id="invitation_code_hint"
                    class="text-xs text-muted-foreground"
                >
                    {{ t('auth.register.invitationCodeHint') }}
                </p>
                <InputError :message="errors.invitation_code" />
            </div>

            <h2 class="text-sm font-semibold">
                {{ t('auth.register.companySectionTitle') }}
            </h2>

            <div class="grid gap-2">
                <Label for="company_name">
                    {{ t('auth.register.companyNameLabel') }}
                </Label>
                <Input
                    id="company_name"
                    type="text"
                    required
                    :tabindex="2"
                    autocomplete="organization"
                    name="company_name"
                    :placeholder="t('auth.register.companyNamePlaceholder')"
                />
                <InputError :message="errors.company_name" />
            </div>

            <div class="grid gap-2">
                <Label for="legal_name">
                    {{ t('auth.register.legalNameLabel') }}
                    <span class="font-normal text-muted-foreground">
                        ({{ t('auth.register.optional') }})
                    </span>
                </Label>
                <Input
                    id="legal_name"
                    type="text"
                    :tabindex="3"
                    autocomplete="off"
                    name="legal_name"
                    :placeholder="t('auth.register.legalNamePlaceholder')"
                />
                <InputError :message="errors.legal_name" />
            </div>

            <div class="grid gap-2">
                <Label for="company_email">
                    {{ t('auth.register.companyEmailLabel') }}
                    <span class="font-normal text-muted-foreground">
                        ({{ t('auth.register.optional') }})
                    </span>
                </Label>
                <Input
                    id="company_email"
                    type="email"
                    :tabindex="4"
                    dir="ltr"
                    autocomplete="off"
                    name="company_email"
                    :placeholder="t('auth.register.companyEmailPlaceholder')"
                />
                <InputError :message="errors.company_email" />
            </div>

            <div class="grid gap-2">
                <Label for="company_phone">
                    {{ t('auth.register.companyPhoneLabel') }}
                    <span class="font-normal text-muted-foreground">
                        ({{ t('auth.register.optional') }})
                    </span>
                </Label>
                <Input
                    id="company_phone"
                    type="tel"
                    :tabindex="5"
                    dir="ltr"
                    autocomplete="tel"
                    name="company_phone"
                    :placeholder="t('auth.register.companyPhonePlaceholder')"
                />
                <InputError :message="errors.company_phone" />
            </div>

            <h2 class="text-sm font-semibold">
                {{ t('auth.register.adminSectionTitle') }}
            </h2>

            <div class="grid gap-2">
                <Label for="name">
                    {{ t('auth.register.adminNameLabel') }}
                </Label>
                <Input
                    id="name"
                    type="text"
                    required
                    :tabindex="6"
                    autocomplete="name"
                    name="name"
                    :placeholder="t('auth.register.adminNamePlaceholder')"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">{{ t('auth.register.emailLabel') }}</Label>
                <Input
                    id="email"
                    type="email"
                    required
                    :tabindex="7"
                    dir="ltr"
                    autocomplete="email"
                    name="email"
                    :placeholder="t('auth.register.emailPlaceholder')"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">
                    {{ t('auth.register.passwordLabel') }}
                </Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="8"
                    autocomplete="new-password"
                    name="password"
                    :placeholder="t('auth.register.passwordPlaceholder')"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">
                    {{ t('auth.register.confirmPasswordLabel') }}
                </Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="9"
                    autocomplete="new-password"
                    name="password_confirmation"
                    :placeholder="t('auth.register.confirmPasswordPlaceholder')"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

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
