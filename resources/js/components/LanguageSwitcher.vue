<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/composables/useLocale';
import type { SupportedLocale } from '@/i18n';

const { t } = useI18n();
const { locale, isSwitching, setLocale } = useLocale();

// There are two languages, so one press switches to the other one.
const other = computed<SupportedLocale>(() =>
    locale.value === 'ar' ? 'en' : 'ar',
);
</script>

<template>
    <Button
        type="button"
        variant="ghost"
        class="h-10 px-2.5"
        :disabled="isSwitching"
        data-test="language-switcher"
        @click="setLocale(other)"
    >
        <span :lang="other">{{ t(`common.languages.${other}`) }}</span>
        <span class="sr-only">{{ t('common.switchLanguage') }}</span>
    </Button>
</template>
