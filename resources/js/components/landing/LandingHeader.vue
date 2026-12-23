<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Menu, X } from '@lucide/vue';
import { ref, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLogo from '@/components/AppLogo.vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import ThemeSwitcher from '@/components/ThemeSwitcher.vue';
import { buttonVariants } from '@/components/ui/button';
import { dashboard, home, login } from '@/routes';

defineProps<{
    links: { href: string; label: string }[];
}>();

const { t } = useI18n();

const isMenuOpen = ref(false);
const menuButton = useTemplateRef<HTMLButtonElement>('menuButton');

function closeWithKeyboard(): void {
    isMenuOpen.value = false;
    menuButton.value?.focus();
}
</script>

<template>
    <header
        class="sticky top-0 z-10 border-b bg-card"
        @keydown.esc="isMenuOpen && closeWithKeyboard()"
    >
        <div
            class="mx-auto flex h-16 max-w-6xl items-center gap-1 px-4 sm:px-6"
        >
            <!-- Only the icon fits on the narrowest phones -->
            <Link
                :href="home()"
                class="me-auto flex rounded-md text-lg outline-none focus-visible:ring-2 focus-visible:ring-ring max-[359px]:[&_svg+svg]:hidden"
            >
                <AppLogo />
            </Link>

            <nav
                class="me-auto hidden md:flex"
                :aria-label="t('common.navigationMenu')"
            >
                <a
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    :class="buttonVariants({ variant: 'ghost' })"
                >
                    {{ link.label }}
                </a>
            </nav>

            <ThemeSwitcher />
            <LanguageSwitcher />

            <Link
                :href="$page.props.auth.user ? dashboard() : login()"
                :class="buttonVariants()"
                class="ms-2 max-md:hidden"
            >
                {{
                    $page.props.auth.user
                        ? t('landing.nav.openDashboard')
                        : t('landing.nav.signIn')
                }}
            </Link>

            <button
                ref="menuButton"
                type="button"
                :class="buttonVariants({ variant: 'ghost', size: 'icon-lg' })"
                class="-me-2 md:hidden"
                :aria-label="t('common.navigationMenu')"
                :aria-expanded="isMenuOpen"
                aria-controls="landing-menu"
                data-test="menu-button"
                @click="isMenuOpen = !isMenuOpen"
            >
                <X v-if="isMenuOpen" class="size-5" />
                <Menu v-else class="size-5" />
            </button>
        </div>

        <nav
            v-show="isMenuOpen"
            id="landing-menu"
            class="border-t px-2 py-2 md:hidden"
            :aria-label="t('common.navigationMenu')"
        >
            <a
                v-for="link in links"
                :key="link.href"
                :href="link.href"
                class="block rounded-md px-3 py-3 text-base outline-none focus-visible:ring-2 focus-visible:ring-ring"
                @click="isMenuOpen = false"
            >
                {{ link.label }}
            </a>
            <Link
                :href="$page.props.auth.user ? dashboard() : login()"
                class="block rounded-md px-3 py-3 text-base font-medium text-highlight outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                {{
                    $page.props.auth.user
                        ? t('landing.nav.openDashboard')
                        : t('landing.nav.signIn')
                }}
            </Link>
        </nav>
    </header>
</template>
