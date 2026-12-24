<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Building2, ClipboardCheck, MessageCircle, Wrench } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import LandingHeader from '@/components/landing/LandingHeader.vue';
import WorkflowCanvas from '@/components/landing/WorkflowCanvas.vue';
import { buttonVariants } from '@/components/ui/button';
import { dashboard, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const props = defineProps<{
    /** Digits only, in international format. Null hides the link. */
    whatsappNumber: string | null;
}>();

const { t } = useI18n();
const page = usePage();

const isGuest = computed(() => !page.props.auth.user);

const whatsappUrl = computed(() =>
    props.whatsappNumber
        ? `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(t('landing.whatsappMessage'))}`
        : null,
);

const links = computed(() => [
    { href: '#how-it-works', label: t('landing.nav.howItWorks') },
    { href: '#about', label: t('landing.nav.about') },
    ...(isGuest.value
        ? [{ href: '#contact', label: t('landing.nav.contact') }]
        : []),
]);

const roles = [
    { key: 'company_admin', icon: Building2 },
    { key: 'follow_up', icon: ClipboardCheck },
    { key: 'technician', icon: Wrench },
] as const;

const facts = ['isolation', 'visibility', 'history', 'phone'] as const;

const currentYear = new Date().getFullYear();
</script>

<template>
    <Head :title="t('landing.metaTitle')" />

    <div class="bg-background text-foreground antialiased">
        <LandingHeader :links="links" />

        <main>
            <div class="canvas-dots">
                <section
                    class="hero mx-auto max-w-6xl px-4 pt-12 pb-4 sm:px-6 lg:pt-14 lg:text-center"
                >
                    <h1
                        class="max-w-4xl text-3xl leading-tight font-semibold tracking-tight text-balance sm:text-4xl lg:mx-auto lg:text-5xl rtl:leading-snug rtl:tracking-normal"
                    >
                        {{ t('landing.title') }}
                    </h1>
                    <p
                        class="mt-4 max-w-2xl text-balance text-muted-foreground sm:text-lg lg:mx-auto lg:max-w-3xl"
                    >
                        {{ t('landing.description') }}
                    </p>

                    <div
                        class="mt-7 flex flex-wrap items-center gap-3 lg:justify-center"
                    >
                        <template v-if="isGuest">
                            <Link
                                :href="login()"
                                :class="buttonVariants({ size: 'lg' })"
                            >
                                {{ t('landing.nav.signIn') }}
                            </Link>
                            <!-- @chisel-registration -->
                            <Link
                                :href="register()"
                                :class="
                                    buttonVariants({
                                        variant: 'outline',
                                        size: 'lg',
                                    })
                                "
                            >
                                {{ t('landing.nav.register') }}
                            </Link>
                            <!-- @end-chisel-registration -->
                        </template>
                        <Link
                            v-else
                            :href="dashboard()"
                            :class="buttonVariants({ size: 'lg' })"
                        >
                            {{ t('landing.nav.openDashboard') }}
                        </Link>
                    </div>
                </section>

                <section
                    id="how-it-works"
                    class="mx-auto max-w-6xl scroll-mt-20 px-4 pt-10 pb-16 sm:px-6 lg:pt-8"
                    aria-labelledby="how-it-works-title"
                >
                    <h2
                        id="how-it-works-title"
                        class="mb-8 text-xl font-semibold lg:sr-only"
                    >
                        {{ t('landing.workflow.title') }}
                    </h2>
                    <WorkflowCanvas />
                </section>
            </div>

            <section class="border-y bg-card">
                <ul
                    class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 md:grid-cols-3 md:gap-10"
                >
                    <li v-for="role in roles" :key="role.key">
                        <h3 class="flex items-center gap-2.5 font-semibold">
                            <component
                                :is="role.icon"
                                class="size-5 shrink-0 text-highlight"
                            />
                            {{ t(`roles.${role.key}.name`) }}
                        </h3>
                        <p class="mt-2 text-pretty text-muted-foreground">
                            {{ t(`landing.roles.${role.key}`) }}
                        </p>
                    </li>
                </ul>
            </section>

            <section
                id="about"
                class="mx-auto grid max-w-6xl scroll-mt-16 gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[2fr_3fr] lg:gap-16 lg:py-20"
            >
                <div>
                    <h2 class="text-2xl font-semibold">
                        {{ t('landing.about.title') }}
                    </h2>
                    <p class="mt-4 text-pretty text-muted-foreground">
                        {{ t('landing.about.text') }}
                    </p>
                </div>
                <dl class="divide-y border-y">
                    <div
                        v-for="fact in facts"
                        :key="fact"
                        class="grid gap-1 py-4 sm:grid-cols-[2fr_3fr] sm:gap-6"
                    >
                        <dt class="font-medium">
                            {{ t(`landing.about.facts.${fact}.title`) }}
                        </dt>
                        <dd class="text-pretty text-muted-foreground">
                            {{ t(`landing.about.facts.${fact}.text`) }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section
                v-if="isGuest"
                id="contact"
                class="scroll-mt-16 bg-sidebar text-sidebar-foreground"
            >
                <div
                    class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-16 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
                >
                    <div class="max-w-xl">
                        <h2 class="text-2xl font-semibold text-white">
                            {{ t('landing.contact.title') }}
                        </h2>
                        <p class="mt-3 text-pretty">
                            {{ t('landing.contact.text') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a
                            v-if="whatsappUrl"
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex h-11 items-center gap-2 rounded-md bg-white px-5 text-sm font-medium text-[#10254a] outline-none hover:bg-white/90 focus-visible:ring-3 focus-visible:ring-sidebar-ring"
                        >
                            <MessageCircle class="size-4 shrink-0" />
                            {{ t('landing.whatsappLink') }}
                        </a>
                        <!-- @chisel-registration -->
                        <Link
                            :href="register()"
                            class="inline-flex h-11 items-center rounded-md border border-white/40 px-5 text-sm font-medium text-white outline-none hover:bg-sidebar-accent focus-visible:ring-3 focus-visible:ring-sidebar-ring"
                        >
                            {{ t('landing.contact.haveInvitation') }}
                        </Link>
                        <!-- @end-chisel-registration -->
                    </div>
                </div>
            </section>
        </main>

        <footer
            class="logo-on-navy border-t border-sidebar-border bg-sidebar text-sidebar-foreground"
        >
            <div
                class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 text-sm sm:px-6 md:flex-row md:items-center"
            >
                <AppLogo class="self-start text-base md:self-center" />
                <nav
                    class="flex flex-wrap gap-x-6 gap-y-2 md:ms-8 md:me-auto"
                    :aria-label="t('landing.footerNav')"
                >
                    <a
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        class="rounded-sm py-1 outline-none hover:text-white focus-visible:ring-2 focus-visible:ring-sidebar-ring"
                    >
                        {{ link.label }}
                    </a>
                </nav>
                <p>{{ t('landing.copyright', { year: currentYear }) }}</p>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.canvas-dots {
    background-image: radial-gradient(
        circle,
        color-mix(in srgb, var(--input) 45%, transparent) 1px,
        transparent 1.5px
    );
    background-size: 22px 22px;
}

/* Keeps the dots away from the text */
.hero {
    background-image: radial-gradient(
        closest-side,
        var(--background) 65%,
        transparent
    );
}

@media (max-width: 63.99rem) {
    .hero {
        background: var(--background);
    }
}
</style>
