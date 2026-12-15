<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Activity,
    ArrowRight,
    Building2,
    CheckCircle2,
    ClipboardCheck,
    Globe,
    Layers,
    Palette,
    RadioTower,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import { ConfigProvider } from 'reka-ui';
import { computed } from 'vue';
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

const heroHighlights = computed(() => [
    t('landing.hero.highlights.compliance'),
    t('landing.hero.highlights.bilingual'),
    t('landing.hero.highlights.governance'),
]);

const previewMetrics = computed(() => [
    {
        key: 'activeContractors',
        label: t('landing.preview.metrics.activeContractors.label'),
        value: t('landing.preview.metrics.activeContractors.value'),
        meta: t('landing.preview.metrics.activeContractors.meta'),
    },
    {
        key: 'openWorkOrders',
        label: t('landing.preview.metrics.openWorkOrders.label'),
        value: t('landing.preview.metrics.openWorkOrders.value'),
        meta: t('landing.preview.metrics.openWorkOrders.meta'),
    },
    {
        key: 'slaAdherence',
        label: t('landing.preview.metrics.slaAdherence.label'),
        value: t('landing.preview.metrics.slaAdherence.value'),
        meta: t('landing.preview.metrics.slaAdherence.meta'),
    },
]);

const previewWorkstreams = computed(() => [
    {
        key: 'fiber',
        title: t('landing.preview.workstreams.fiber.title'),
        contractor: t('landing.preview.workstreams.fiber.contractor'),
        status: t('landing.preview.workstreams.fiber.status'),
        badgeClass: 'border-blue-200 bg-blue-50 text-blue-800',
    },
    {
        key: 'ran',
        title: t('landing.preview.workstreams.ran.title'),
        contractor: t('landing.preview.workstreams.ran.contractor'),
        status: t('landing.preview.workstreams.ran.status'),
        badgeClass: 'border-amber-200 bg-amber-50 text-amber-800',
    },
    {
        key: 'power',
        title: t('landing.preview.workstreams.power.title'),
        contractor: t('landing.preview.workstreams.power.contractor'),
        status: t('landing.preview.workstreams.power.status'),
        badgeClass: 'border-emerald-200 bg-emerald-50 text-emerald-800',
    },
]);

const capabilities = computed(() => [
    {
        key: 'onboarding',
        icon: Users,
        title: t('landing.capabilities.items.onboarding.title'),
        description: t('landing.capabilities.items.onboarding.description'),
    },
    {
        key: 'dispatch',
        icon: RadioTower,
        title: t('landing.capabilities.items.dispatch.title'),
        description: t('landing.capabilities.items.dispatch.description'),
    },
    {
        key: 'sla',
        icon: ClipboardCheck,
        title: t('landing.capabilities.items.sla.title'),
        description: t('landing.capabilities.items.sla.description'),
    },
    {
        key: 'governance',
        icon: ShieldCheck,
        title: t('landing.capabilities.items.governance.title'),
        description: t('landing.capabilities.items.governance.description'),
    },
]);

const workflowSteps = computed(() => [
    {
        key: 'qualify',
        step: t('landing.workflow.steps.qualify.step'),
        title: t('landing.workflow.steps.qualify.title'),
        description: t('landing.workflow.steps.qualify.description'),
    },
    {
        key: 'execute',
        step: t('landing.workflow.steps.execute.step'),
        title: t('landing.workflow.steps.execute.title'),
        description: t('landing.workflow.steps.execute.description'),
    },
    {
        key: 'verify',
        step: t('landing.workflow.steps.verify.step'),
        title: t('landing.workflow.steps.verify.title'),
        description: t('landing.workflow.steps.verify.description'),
    },
]);

const governancePoints = computed(() => [
    {
        key: 'isolation',
        icon: Building2,
        title: t('landing.governance.points.isolation.title'),
        description: t('landing.governance.points.isolation.description'),
    },
    {
        key: 'bilingual',
        icon: Globe,
        title: t('landing.governance.points.bilingual.title'),
        description: t('landing.governance.points.bilingual.description'),
    },
    {
        key: 'theme',
        icon: Palette,
        title: t('landing.governance.points.theme.title'),
        description: t('landing.governance.points.theme.description'),
    },
]);
</script>

<template>
    <Head :title="t('landing.metaTitle')" />

    <ConfigProvider :dir="dir">
        <!-- Force Light Enterprise presentation on the public landing page without altering stored app theme -->
        <div
            :dir="dir"
            style="color-scheme: light"
            class="min-h-screen bg-white text-start text-slate-900 antialiased selection:bg-[#0F2A4A] selection:text-white"
        >
            <!-- Top Enterprise Navigation -->
            <header
                class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur-sm"
            >
                <div
                    class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"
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
                        <span class="flex flex-col">
                            <span
                                class="text-sm font-semibold tracking-tight text-slate-900"
                            >
                                {{ t('common.appName') }}
                            </span>
                            <span
                                class="hidden text-xs text-slate-500 sm:block"
                            >
                                {{ t('landing.brandTagline') }}
                            </span>
                        </span>
                    </Link>

                    <nav
                        class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex"
                        :aria-label="t('common.navigationMenu')"
                    >
                        <a
                            href="#capabilities"
                            class="transition-colors hover:text-[#0F2A4A]"
                        >
                            {{ t('landing.nav.capabilities') }}
                        </a>
                        <a
                            href="#workflow"
                            class="transition-colors hover:text-[#0F2A4A]"
                        >
                            {{ t('landing.nav.workflow') }}
                        </a>
                        <a
                            href="#governance"
                            class="transition-colors hover:text-[#0F2A4A]"
                        >
                            {{ t('landing.nav.governance') }}
                        </a>
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <LanguageSwitcher tone="light" />

                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            class="inline-flex h-9 items-center gap-1.5 rounded-md bg-[#0F2A4A] px-4 text-sm font-medium text-white shadow-xs transition-colors hover:bg-[#163B66] focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none"
                        >
                            <span>{{ t('landing.nav.openDashboard') }}</span>
                            <ArrowRight class="size-4 rtl:rotate-180" />
                        </Link>

                        <template v-else>
                            <Link
                                :href="login()"
                                class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:outline-none"
                            >
                                {{ t('landing.nav.signIn') }}
                            </Link>

                            <!-- @chisel-registration -->
                            <Link
                                :href="register()"
                                class="inline-flex h-9 items-center rounded-md bg-[#0F2A4A] px-4 text-sm font-medium text-white shadow-xs transition-colors hover:bg-[#163B66] focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none"
                            >
                                {{ t('landing.nav.register') }}
                            </Link>
                            <!-- @end-chisel-registration -->
                        </template>
                    </div>
                </div>
            </header>

            <main>
                <!-- Hero Section -->
                <section
                    class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-slate-50 via-white to-white"
                >
                    <div
                        class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 md:py-20 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-24"
                    >
                        <div class="lg:col-span-6">
                            <div
                                class="mb-5 inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50/80 px-3 py-1 text-xs font-medium text-[#0F2A4A]"
                            >
                                <Layers class="size-3.5 text-blue-700" />
                                <span>{{ t('landing.hero.badge') }}</span>
                            </div>

                            <h1
                                class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl lg:text-[2.75rem] lg:leading-[1.15]"
                            >
                                {{ t('landing.hero.title') }}
                            </h1>

                            <p
                                class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg"
                            >
                                {{ t('landing.hero.subtitle') }}
                            </p>

                            <div class="mt-8 flex flex-wrap items-center gap-3">
                                <Link
                                    v-if="$page.props.auth.user"
                                    :href="dashboard()"
                                    class="inline-flex h-11 items-center gap-2 rounded-md bg-[#0F2A4A] px-5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-[#163B66] focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none"
                                >
                                    <span>{{
                                        t(
                                            'landing.hero.primaryCtaAuthenticated',
                                        )
                                    }}</span>
                                    <ArrowRight class="size-4 rtl:rotate-180" />
                                </Link>

                                <Link
                                    v-else
                                    :href="login()"
                                    class="inline-flex h-11 items-center gap-2 rounded-md bg-[#0F2A4A] px-5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-[#163B66] focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none"
                                >
                                    <span>{{
                                        t('landing.hero.primaryCtaGuest')
                                    }}</span>
                                    <ArrowRight class="size-4 rtl:rotate-180" />
                                </Link>

                                <a
                                    href="#capabilities"
                                    class="inline-flex h-11 items-center rounded-md border border-slate-300 bg-white px-5 text-sm font-medium text-slate-700 shadow-xs transition-colors hover:bg-slate-50 hover:text-slate-900 focus-visible:ring-2 focus-visible:ring-[#1E40AF] focus-visible:ring-offset-2 focus-visible:outline-none"
                                >
                                    {{ t('landing.hero.secondaryCta') }}
                                </a>
                            </div>

                            <ul
                                class="mt-8 grid gap-3 border-t border-slate-200 pt-6 sm:grid-cols-3"
                            >
                                <li
                                    v-for="item in heroHighlights"
                                    :key="item"
                                    class="flex items-start gap-2 text-xs font-medium text-slate-600"
                                >
                                    <CheckCircle2
                                        class="mt-0.5 size-4 shrink-0 text-emerald-600"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Illustrative Operations Preview Panel -->
                        <div class="lg:col-span-6">
                            <div
                                class="rounded-xl border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/50 sm:p-6"
                            >
                                <div
                                    class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4"
                                >
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-[#0F2A4A]"
                                        >
                                            <Activity class="size-4" />
                                        </span>
                                        <div>
                                            <p
                                                class="text-sm font-semibold text-slate-900"
                                            >
                                                {{
                                                    t(
                                                        'landing.preview.headerTitle',
                                                    )
                                                }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{
                                                    t(
                                                        'landing.preview.headerSubtitle',
                                                    )
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-[11px] font-medium text-slate-600"
                                    >
                                        {{ t('landing.preview.statusBadge') }}
                                    </span>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                    <div
                                        v-for="metric in previewMetrics"
                                        :key="metric.key"
                                        class="rounded-lg border border-slate-200/80 bg-slate-50/70 p-3.5"
                                    >
                                        <p class="text-xs text-slate-500">
                                            {{ metric.label }}
                                        </p>
                                        <p
                                            class="mt-1.5 text-xl font-semibold tracking-tight text-[#0F2A4A]"
                                        >
                                            {{ metric.value }}
                                        </p>
                                        <p
                                            class="mt-1 text-[11px] text-slate-500"
                                        >
                                            {{ metric.meta }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <p
                                        class="mb-2.5 text-xs font-semibold tracking-wide text-slate-500 uppercase"
                                    >
                                        {{
                                            t(
                                                'landing.preview.workstreamsTitle',
                                            )
                                        }}
                                    </p>
                                    <div
                                        class="divide-y divide-slate-100 rounded-lg border border-slate-200/80 bg-white"
                                    >
                                        <div
                                            v-for="row in previewWorkstreams"
                                            :key="row.key"
                                            class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-3"
                                        >
                                            <div class="min-w-0">
                                                <p
                                                    class="truncate text-sm font-medium text-slate-900"
                                                >
                                                    {{ row.title }}
                                                </p>
                                                <p
                                                    class="truncate text-xs text-slate-500"
                                                >
                                                    {{ row.contractor }}
                                                </p>
                                            </div>
                                            <span
                                                class="inline-flex shrink-0 items-center rounded-md border px-2 py-0.5 text-xs font-medium"
                                                :class="row.badgeClass"
                                            >
                                                {{ row.status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Capabilities Section -->
                <section id="capabilities" class="bg-white py-16 sm:py-20">
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="max-w-2xl">
                            <p
                                class="text-xs font-semibold tracking-wider text-blue-700 uppercase"
                            >
                                {{ t('landing.capabilities.eyebrow') }}
                            </p>
                            <h2
                                class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl"
                            >
                                {{ t('landing.capabilities.title') }}
                            </h2>
                            <p class="mt-3 text-base text-slate-600">
                                {{ t('landing.capabilities.subtitle') }}
                            </p>
                        </div>

                        <div
                            class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4"
                        >
                            <article
                                v-for="card in capabilities"
                                :key="card.key"
                                class="rounded-xl border border-slate-200 bg-slate-50/50 p-6 transition-colors hover:border-slate-300 hover:bg-white"
                            >
                                <div
                                    class="flex size-10 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-[#0F2A4A]"
                                >
                                    <component :is="card.icon" class="size-5" />
                                </div>
                                <h3
                                    class="mt-4 text-base font-semibold text-slate-900"
                                >
                                    {{ card.title }}
                                </h3>
                                <p
                                    class="mt-2 text-sm leading-relaxed text-slate-600"
                                >
                                    {{ card.description }}
                                </p>
                            </article>
                        </div>
                    </div>
                </section>

                <!-- Operational Workflow Section -->
                <section
                    id="workflow"
                    class="border-y border-slate-200 bg-slate-50 py-16 sm:py-20"
                >
                    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="max-w-2xl">
                            <p
                                class="text-xs font-semibold tracking-wider text-blue-700 uppercase"
                            >
                                {{ t('landing.workflow.eyebrow') }}
                            </p>
                            <h2
                                class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl"
                            >
                                {{ t('landing.workflow.title') }}
                            </h2>
                            <p class="mt-3 text-base text-slate-600">
                                {{ t('landing.workflow.subtitle') }}
                            </p>
                        </div>

                        <div class="mt-10 grid gap-6 md:grid-cols-3">
                            <div
                                v-for="item in workflowSteps"
                                :key="item.key"
                                class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs"
                            >
                                <span
                                    class="inline-flex rounded-md bg-[#0F2A4A] px-2.5 py-1 text-xs font-semibold tracking-wider text-white"
                                >
                                    {{ item.step }}
                                </span>
                                <h3
                                    class="mt-4 text-base font-semibold text-slate-900"
                                >
                                    {{ item.title }}
                                </h3>
                                <p
                                    class="mt-2 text-sm leading-relaxed text-slate-600"
                                >
                                    {{ item.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Governance & Access Section -->
                <section id="governance" class="bg-white py-16 sm:py-20">
                    <div
                        class="mx-auto grid max-w-7xl items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8"
                    >
                        <div class="lg:col-span-7">
                            <p
                                class="text-xs font-semibold tracking-wider text-blue-700 uppercase"
                            >
                                {{ t('landing.governance.eyebrow') }}
                            </p>
                            <h2
                                class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl"
                            >
                                {{ t('landing.governance.title') }}
                            </h2>
                            <p class="mt-3 text-base text-slate-600">
                                {{ t('landing.governance.subtitle') }}
                            </p>

                            <div class="mt-8 space-y-5">
                                <div
                                    v-for="point in governancePoints"
                                    :key="point.key"
                                    class="flex items-start gap-4 rounded-xl border border-slate-200/80 bg-slate-50/50 p-4"
                                >
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#0F2A4A] shadow-xs ring-1 ring-slate-200"
                                    >
                                        <component
                                            :is="point.icon"
                                            class="size-4"
                                        />
                                    </span>
                                    <div>
                                        <h3
                                            class="text-sm font-semibold text-slate-900"
                                        >
                                            {{ point.title }}
                                        </h3>
                                        <p class="mt-1 text-sm text-slate-600">
                                            {{ point.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <div
                                class="rounded-xl border border-slate-200 bg-[#0F2A4A] p-7 text-white shadow-md sm:p-8"
                            >
                                <h3 class="text-xl font-semibold">
                                    {{ t('landing.governance.ctaTitle') }}
                                </h3>
                                <p
                                    class="mt-3 text-sm leading-relaxed text-slate-200"
                                >
                                    {{ t('landing.governance.ctaSubtitle') }}
                                </p>

                                <div class="mt-6 flex flex-wrap gap-3">
                                    <Link
                                        v-if="$page.props.auth.user"
                                        :href="dashboard()"
                                        class="inline-flex h-10 items-center gap-2 rounded-md bg-white px-4 text-sm font-medium text-[#0F2A4A] transition-colors hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#0F2A4A] focus-visible:outline-none"
                                    >
                                        <span>{{
                                            t('landing.governance.ctaDashboard')
                                        }}</span>
                                        <ArrowRight
                                            class="size-4 rtl:rotate-180"
                                        />
                                    </Link>

                                    <template v-else>
                                        <Link
                                            :href="login()"
                                            class="inline-flex h-10 items-center gap-2 rounded-md bg-white px-4 text-sm font-medium text-[#0F2A4A] transition-colors hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#0F2A4A] focus-visible:outline-none"
                                        >
                                            <span>{{
                                                t(
                                                    'landing.governance.ctaPrimary',
                                                )
                                            }}</span>
                                            <ArrowRight
                                                class="size-4 rtl:rotate-180"
                                            />
                                        </Link>

                                        <!-- @chisel-registration -->
                                        <Link
                                            :href="register()"
                                            class="inline-flex h-10 items-center rounded-md border border-white/25 bg-white/10 px-4 text-sm font-medium text-white transition-colors hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
                                        >
                                            {{
                                                t(
                                                    'landing.governance.ctaSecondary',
                                                )
                                            }}
                                        </Link>
                                        <!-- @end-chisel-registration -->
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Footer -->
            <footer class="border-t border-slate-200 bg-slate-50">
                <div
                    class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8"
                >
                    <div class="max-w-md">
                        <div class="flex items-center gap-2.5">
                            <span
                                class="flex size-7 items-center justify-center rounded-md bg-[#0F2A4A] text-white"
                            >
                                <AppLogoIcon class="size-4 fill-current" />
                            </span>
                            <span class="text-sm font-semibold text-slate-900">
                                {{ t('common.appName') }}
                            </span>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            {{ t('landing.footer.description') }}
                        </p>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-6 text-xs text-slate-600"
                    >
                        <a href="#capabilities" class="hover:text-slate-900">
                            {{ t('landing.nav.capabilities') }}
                        </a>
                        <a href="#workflow" class="hover:text-slate-900">
                            {{ t('landing.nav.workflow') }}
                        </a>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            class="font-medium text-[#0F2A4A] hover:underline"
                        >
                            {{ t('nav.dashboard') }}
                        </Link>
                        <Link
                            v-else
                            :href="login()"
                            class="font-medium text-[#0F2A4A] hover:underline"
                        >
                            {{ t('nav.logIn') }}
                        </Link>
                    </div>
                </div>
                <div
                    class="border-t border-slate-200/80 bg-slate-100/60 py-4 text-center text-xs text-slate-500"
                >
                    {{ t('landing.footer.copyright', { year: currentYear }) }}
                </div>
            </footer>
        </div>
    </ConfigProvider>
</template>
