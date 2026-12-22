<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const { t } = useI18n();
</script>

<template>
    <!-- Scales with the font size, and keeps the same order in Arabic -->
    <span dir="ltr" class="inline-flex shrink-0 items-center gap-[0.4em]">
        <AppLogoIcon class="h-[1.7em] w-auto shrink-0" />
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 -0.2 55.7 11"
            aria-hidden="true"
            class="h-[1.05em] w-auto shrink-0 group-data-[collapsible=icon]:hidden"
        >
            <g fill="none" stroke-width="1.85">
                <path
                    stroke="var(--logo-text)"
                    d="M0 1.3H7.8M3.9 1.3V10.5M10 3.4V10.5M18 4.95A2.85 2.85 0 1 0 18 8.95M21.2 0V10.5"
                />
                <path
                    stroke="var(--logo-accent)"
                    d="M29.4 .4V9.6H35M37.6 3.4V10.5M41.2 3.4V10.5M41.2 6.9C41.2 5 42.3 4.1 43.7 4.1C45.2 4.1 46.1 5.1 46.1 6.8V10.5M50.1 0V10.5"
                />
            </g>
            <g fill="var(--logo-text)">
                <circle cx="10" cy="1.2" r="1.1" />
                <path
                    d="M24 3.4H26.4L22.1 7.9V5.4ZM22.7 6.9L24.3 5.4L26.7 10.5H24.4Z"
                />
            </g>
            <g fill="var(--logo-accent)">
                <circle cx="37.6" cy="1.2" r="1.1" />
                <path
                    d="M52.9 3.4H55.3L51 7.9V5.4ZM51.6 6.9L53.2 5.4L55.6 10.5H53.3Z"
                />
            </g>
        </svg>
        <span class="sr-only">{{ t('common.appName') }}</span>
    </span>
</template>
