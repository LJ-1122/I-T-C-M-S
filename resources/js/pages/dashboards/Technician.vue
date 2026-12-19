<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Wrench } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';

const { t } = useI18n();
</script>

<template>
    <Head :title="t('technicianDashboard.metaTitle')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('technicianDashboard.eyebrow')"
            :title="t('technicianDashboard.title')"
            :subtitle="t('technicianDashboard.subtitle')"
        />
        <DashboardEmptyState :icon="Wrench" />
    </div>
</template>
