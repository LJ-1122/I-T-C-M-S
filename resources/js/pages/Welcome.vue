<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { ConfigProvider } from 'reka-ui';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { buttonVariants } from '@/components/ui/button';
import { useLocale } from '@/composables/useLocale';
import { dashboard, home, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const { t } = useI18n();
const { dir } = useLocale();

const currentYear = new Date().getFullYear();

const primaryButton = buttonVariants({ size: 'lg' });
const secondaryButton = buttonVariants({ variant: 'outline', size: 'lg' });
</script>

<template>
    <Head :title="t('landing.metaTitle')" />

    <ConfigProvider :dir="dir">
        <div
            :dir="dir"
            class="flex min-h-screen flex-col bg-background text-start text-foreground antialiased"
        >
            <header class="border-b bg-card">
                <div
                    class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6"
                >
                    <Link
                        :href="home()"
                        class="flex rounded-md text-lg outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <AppLogo />
                    </Link>

                    <LanguageSwitcher />
                </div>
            </header>

            <main class="flex flex-1 items-center">
                <section class="mx-auto w-full max-w-5xl px-4 py-16 sm:px-6">
                    <h1
                        class="max-w-2xl text-3xl font-semibold tracking-tight sm:text-4xl"
                    >
                        {{ t('landing.title') }}
                    </h1>
                    <p class="mt-4 max-w-2xl text-base text-muted-foreground">
                        {{ t('landing.description') }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            :class="primaryButton"
                        >
                            <span>{{ t('landing.nav.openDashboard') }}</span>
                            <ArrowRight class="size-4 rtl:rotate-180" />
                        </Link>

                        <template v-else>
                            <Link :href="login()" :class="primaryButton">
                                {{ t('landing.nav.signIn') }}
                            </Link>

                            <!-- @chisel-registration -->
                            <Link :href="register()" :class="secondaryButton">
                                {{ t('landing.nav.register') }}
                            </Link>
                            <!-- @end-chisel-registration -->
                        </template>
                    </div>

                    <p
                        v-if="!$page.props.auth.user"
                        class="mt-4 text-sm text-muted-foreground"
                    >
                        {{ t('landing.registerHint') }}
                    </p>
                </section>
            </main>

            <footer class="border-t">
                <p
                    class="mx-auto max-w-5xl px-4 py-6 text-xs text-muted-foreground sm:px-6"
                >
                    {{ t('landing.copyright', { year: currentYear }) }}
                </p>
            </footer>
        </div>
    </ConfigProvider>
</template>
