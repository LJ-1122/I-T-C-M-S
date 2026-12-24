<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { LogOut } from '@lucide/vue';
import { ConfigProvider } from 'reka-ui';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { Button } from '@/components/ui/button';
import { Toaster } from '@/components/ui/sonner';
import { useLocale } from '@/composables/useLocale';
import { dashboard, logout } from '@/routes/platform';

const { t } = useI18n();
const { dir } = useLocale();
</script>

<template>
    <ConfigProvider :dir="dir">
        <div class="min-h-svh overflow-x-clip bg-background">
            <header class="border-b bg-card">
                <div
                    class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-2 px-4 md:px-6"
                >
                    <Link
                        :href="dashboard()"
                        class="flex rounded-md outline-none focus-visible:ring-2 focus-visible:ring-ring max-[359px]:[&_svg+svg]:hidden"
                    >
                        <AppLogo />
                    </Link>
                    <div class="flex items-center gap-1">
                        <ThemeSwitcher />
                        <LanguageSwitcher />
                        <Button variant="ghost" size="sm" as-child>
                            <Link
                                :href="logout()"
                                as="button"
                                data-test="platform-logout"
                            >
                                <LogOut
                                    class="size-4 rtl:-scale-x-100"
                                    aria-hidden="true"
                                />
                                <span class="sr-only sm:not-sr-only">
                                    {{ t('nav.logOut') }}
                                </span>
                            </Link>
                        </Button>
                    </div>
                </div>
            </header>
            <main class="mx-auto max-w-6xl">
                <slot />
            </main>
        </div>
        <Toaster />
    </ConfigProvider>
</template>
