<script setup lang="ts">
import { Form, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import GoogleButton from '@/components/GoogleButton.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { connect, disconnect } from '@/routes/google';

export type Props = {
    canUseGoogle: boolean;
    googleConnected: boolean;
};

defineProps<Props>();

const { t } = useI18n();
const page = usePage();
</script>

<template>
    <div v-if="canUseGoogle" class="space-y-6">
        <Heading
            variant="small"
            :title="t('settings.google.title')"
            :description="t('settings.google.description')"
        />

        <Form
            v-if="googleConnected"
            v-bind="disconnect.form()"
            :options="{ preserveScroll: true }"
            v-slot="{ processing }"
            class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border p-4"
        >
            <p class="text-sm">{{ t('settings.google.connected') }}</p>
            <Button
                variant="outline"
                :disabled="processing"
                data-test="disconnect-google"
            >
                {{ t('settings.google.disconnect') }}
            </Button>
        </Form>
        <Form
            v-else
            v-bind="connect.form()"
            v-slot="{ processing }"
            class="grid justify-items-start gap-2"
        >
            <GoogleButton :disabled="processing" data-test="connect-google">
                {{ t('settings.google.connect') }}
            </GoogleButton>
            <InputError :message="page.props.errors.google" />
        </Form>
    </div>
</template>
