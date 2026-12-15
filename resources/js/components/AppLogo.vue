<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const { t } = useI18n();
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground shadow-xs"
    >
        <AppLogoIcon class="size-4.5 fill-current" />
    </div>
    <div class="ms-1 grid flex-1 text-start text-sm">
        <span class="truncate leading-tight font-semibold tracking-tight">{{
            t('common.appName')
        }}</span>
        <span
            class="truncate text-[11px] leading-tight text-muted-foreground"
            >{{ t('landing.brandTagline') }}</span
        >
    </div>
</template>
