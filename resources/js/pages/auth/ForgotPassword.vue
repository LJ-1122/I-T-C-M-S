<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { MessageCircle } from '@lucide/vue';
import { computed, watchEffect } from 'vue';
import { useI18n } from 'vue-i18n';
import FormField from '@/components/FormField.vue';
import GoogleButton from '@/components/GoogleButton.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { redirect } from '@/routes/google';
import { email } from '@/routes/password';

const props = defineProps<{
    status?: string;
    sendsEmail: boolean;
    whatsappNumber: string | null;
    canUseGoogle: boolean;
}>();

const { t } = useI18n();

watchEffect(() => {
    setLayoutProps({
        title: t('auth.forgotPassword.title'),
        description: props.sendsEmail
            ? t('auth.forgotPassword.description')
            : t('auth.forgotPassword.askDescription'),
    });
});

const whatsappUrl = computed(() =>
    props.whatsappNumber
        ? `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(t('auth.forgotPassword.whatsappMessage'))}`
        : null,
);
</script>

<template>
    <Head :title="t('auth.forgotPassword.title')" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-success"
    >
        {{ status }}
    </div>

    <div class="space-y-6">
        <Form
            v-if="sendsEmail"
            v-bind="email.form()"
            v-slot="{ errors, processing }"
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
                    autocomplete="off"
                    v-focus
                    dir="ltr"
                    required
                />
            </FormField>

            <div class="my-6 flex items-center justify-start">
                <Button
                    class="w-full"
                    :disabled="processing"
                    data-test="email-password-reset-link-button"
                >
                    <Spinner v-if="processing" />
                    {{ t('auth.forgotPassword.submit') }}
                </Button>
            </div>
        </Form>

        <div v-if="canUseGoogle" class="grid gap-3 text-center">
            <p class="text-sm text-muted-foreground">
                {{ t('auth.forgotPassword.googleHint') }}
            </p>
            <GoogleButton as="a" :href="redirect.url()" class="w-full">
                {{ t('auth.login.google') }}
            </GoogleButton>
        </div>
        <div class="grid gap-3 text-center text-sm text-muted-foreground">
            <p>{{ t('auth.forgotPassword.staffHint') }}</p>
            <p>{{ t('auth.forgotPassword.adminHint') }}</p>
        </div>
        <Button v-if="whatsappUrl" variant="outline" class="w-full" as-child>
            <a :href="whatsappUrl" target="_blank" rel="noopener">
                <MessageCircle class="size-4" aria-hidden="true" />
                {{ t('auth.forgotPassword.whatsappLink') }}
            </a>
        </Button>
        <div class="text-center text-sm">
            <TextLink :href="login()">
                {{ t('auth.forgotPassword.back') }}
            </TextLink>
        </div>
    </div>
</template>
