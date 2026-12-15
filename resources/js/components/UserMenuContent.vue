<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Globe, LogIn, LogOut, Settings, UserPlus } from '@lucide/vue';
import { useI18n } from 'vue-i18n';
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import UserInfo from '@/components/UserInfo.vue';
import { home, login, logout, register } from '@/routes';
import { edit } from '@/routes/profile';
import type { User } from '@/types';

type Props = {
    user: User;
    isDemo?: boolean;
};

const handleLogout = () => {
    router.flushAll();
};

withDefaults(defineProps<Props>(), {
    isDemo: false,
});

const { t } = useI18n();
</script>

<template>
    <DropdownMenuLabel class="p-0 font-normal">
        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
            <UserInfo :user="user" :show-email="true" />
        </div>
    </DropdownMenuLabel>
    <DropdownMenuSeparator />

    <template v-if="!isDemo">
        <DropdownMenuGroup>
            <DropdownMenuItem :as-child="true">
                <Link
                    class="block w-full cursor-pointer"
                    :href="edit()"
                    prefetch
                >
                    <Settings class="me-2 h-4 w-4" />
                    {{ t('nav.settings') }}
                </Link>
            </DropdownMenuItem>
            <DropdownMenuItem :as-child="true">
                <Link class="block w-full cursor-pointer" :href="home()">
                    <Globe class="me-2 h-4 w-4" />
                    {{ t('nav.publicHome') }}
                </Link>
            </DropdownMenuItem>
        </DropdownMenuGroup>
        <DropdownMenuSeparator />
        <DropdownMenuItem :as-child="true">
            <Link
                class="block w-full cursor-pointer"
                :href="logout()"
                @click="handleLogout"
                as="button"
                data-test="logout-button"
            >
                <LogOut class="me-2 h-4 w-4" />
                {{ t('nav.logOut') }}
            </Link>
        </DropdownMenuItem>
    </template>

    <template v-else>
        <DropdownMenuGroup>
            <DropdownMenuItem :as-child="true">
                <Link class="block w-full cursor-pointer" :href="home()">
                    <Globe class="me-2 h-4 w-4" />
                    {{ t('nav.publicHome') }}
                </Link>
            </DropdownMenuItem>
            <DropdownMenuItem :as-child="true">
                <Link class="block w-full cursor-pointer" :href="login()">
                    <LogIn class="me-2 h-4 w-4" />
                    {{ t('nav.signInReal') }}
                </Link>
            </DropdownMenuItem>
            <DropdownMenuItem :as-child="true">
                <Link class="block w-full cursor-pointer" :href="register()">
                    <UserPlus class="me-2 h-4 w-4" />
                    {{ t('nav.register') }}
                </Link>
            </DropdownMenuItem>
        </DropdownMenuGroup>
    </template>
</template>
