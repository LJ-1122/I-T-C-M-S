<script setup lang="ts">
import { Info } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';

const { t } = useI18n();
</script>

<template>
    <Alert
        class="border-primary/20 bg-primary/5 text-foreground dark:border-primary/30 dark:bg-primary/10"
    >
        <Info class="size-4 text-primary" />
        <AlertTitle class="text-xs font-semibold">
            {{ t('common.demoNoticeTitle') }}
        </AlertTitle>
        <AlertDescription class="text-xs text-muted-foreground">
            {{ t('common.demoNoticeDescription') }}
        </AlertDescription>
    </Alert>
</template>
