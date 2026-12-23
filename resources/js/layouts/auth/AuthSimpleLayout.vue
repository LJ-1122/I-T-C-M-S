<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ConfigProvider } from 'reka-ui';
import AppLogo from '@/components/AppLogo.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { useLocale } from '@/composables/useLocale';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const { dir } = useLocale();
</script>

<template>
    <ConfigProvider :dir="dir">
        <div
            class="relative flex min-h-svh flex-col items-center justify-center gap-6 overflow-x-clip bg-background p-6 pt-20 md:p-10"
        >
            <div class="absolute end-4 top-4 flex gap-1 md:end-6 md:top-6">
                <ThemeSwitcher />
                <LanguageSwitcher />
            </div>

            <main class="flex w-full max-w-md flex-col items-center gap-6">
                <Link
                    :href="home()"
                    class="flex rounded-md text-2xl outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <AppLogo />
                </Link>

                <div
                    class="flex w-full flex-col gap-8 sm:rounded-xl sm:border sm:bg-card sm:p-8 sm:shadow-sm"
                >
                    <div class="flex flex-col items-center gap-4">
                        <div class="space-y-2 text-center">
                            <h1 class="text-xl font-medium">{{ title }}</h1>
                            <p
                                class="text-center text-sm text-muted-foreground"
                            >
                                {{ description }}
                            </p>
                        </div>
                    </div>
                    <slot />
                </div>
            </main>
        </div>
    </ConfigProvider>
</template>
