<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { ConfigProvider } from 'reka-ui';
import { useI18n } from 'vue-i18n';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { useLocale } from '@/composables/useLocale';
import { dashboard, home, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const { t } = useI18n();
const { dir } = useLocale();

const currentYear = new Date().getFullYear();

const primaryButton =
    'inline-flex h-10 items-center gap-1.5 rounded-md bg-[#0F2A4A] px-5 text-sm font-medium text-white shadow-xs transition-colors hover:bg-[#163B66] focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none';
const secondaryButton =
    'inline-flex h-10 items-center rounded-md border border-slate-300 px-5 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:outline-none';
</script>

<template>
    <Head :title="t('landing.metaTitle')" />

    <ConfigProvider :dir="dir">
        <!-- The public page always uses the light theme, without changing the stored app theme -->
        <div
            :dir="dir"
            style="color-scheme: light"
            class="flex min-h-screen flex-col bg-white text-start text-slate-900 antialiased"
        >
            <header class="border-b border-slate-200/80">
                <div
                    class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6"
                >
                    <Link
                        :href="home()"
                        class="flex items-center gap-3 rounded-md focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:outline-none"
                    >
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#0F2A4A] text-white shadow-xs"
                        >
                            <AppLogoIcon class="size-5 fill-current" />
                        </span>
                        <span class="text-sm font-semibold tracking-tight">
                            {{ t('common.appName') }}
                        </span>
                    </Link>

                    <LanguageSwitcher tone="light" />
                </div>
            </header>

            <main class="flex flex-1 items-center">
                <section class="mx-auto w-full max-w-5xl px-4 py-16 sm:px-6">
                    <h1
                        class="max-w-2xl text-3xl font-semibold tracking-tight text-[#0F2A4A] sm:text-4xl"
                    >
                        {{ t('landing.title') }}
                    </h1>
                    <p class="mt-4 max-w-2xl text-base text-slate-600">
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
                        class="mt-4 text-sm text-slate-500"
                    >
                        {{ t('landing.registerHint') }}
                    </p>
                </section>
            </main>

            <footer class="border-t border-slate-200/80">
                <p
                    class="mx-auto max-w-5xl px-4 py-6 text-xs text-slate-500 sm:px-6"
                >
                    {{ t('landing.copyright', { year: currentYear }) }}
                </p>
            </footer>
        </div>
    </ConfigProvider>
</template>
