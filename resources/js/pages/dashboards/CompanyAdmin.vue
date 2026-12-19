<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Building2 } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';

const { t } = useI18n();
</script>

<template>
    <Head :title="t('adminDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('adminDashboard.eyebrow')"
            :title="t('adminDashboard.title')"
            :subtitle="t('adminDashboard.subtitle')"
        />
        <DashboardEmptyState :icon="Building2" />
    </div>
</template>
