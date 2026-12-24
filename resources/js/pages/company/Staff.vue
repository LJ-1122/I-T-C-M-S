<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { KeyRound, Pencil, UserPlus, Users } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import AppDialogContent from '@/components/AppDialogContent.vue';
import CopyField from '@/components/CopyField.vue';
import FormField from '@/components/FormField.vue';
import FormSelect from '@/components/FormSelect.vue';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Dialog, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { useKeptFlash } from '@/composables/useKeptFlash';
import { login } from '@/routes';
import { resetPassword, store, update } from '@/routes/staff';
import type { CompanyRole } from '@/types';

type Person = {
    id: number;
    name: string;
    email: string;
    role: CompanyRole;
    team: string | null;
    password: 'own' | 'temporary' | 'expired';
};

const props = defineProps<{
    staff: Person[];
    teams: { id: number; name: string }[];
}>();

const { t } = useI18n();

const editing = ref<Person | null>(null);
const formOpen = ref(false);
const resetting = ref<Person | null>(null);
const form = useForm<{
    name: string;
    email: string;
    role: CompanyRole;
    team_id: number | null;
}>({ name: '', email: '', role: 'technician', team_id: null });
const resetForm = useForm({});

const roles = computed(() =>
    (['technician', 'follow_up'] as const).map((role) => ({
        id: role,
        name: t(`roles.${role}.short`),
    })),
);

// The server cannot show the password again, so it stays while it still works.
const newest = useKeptFlash('credentials');
const credentials = computed(() =>
    props.staff.some(
        ({ email, password }) =>
            email === newest.value?.email && password === 'temporary',
    )
        ? newest.value
        : undefined,
);
const signInUrl = computed(
    () =>
        new URL(
            login.url(),
            typeof window === 'undefined'
                ? 'http://localhost'
                : window.location.origin,
        ).href,
);
const whatsappHref = computed(() =>
    credentials.value
        ? `https://wa.me/?text=${encodeURIComponent(
              t('staff.whatsappMessage', {
                  link: signInUrl.value,
                  email: credentials.value.email,
                  password: credentials.value.password,
              }),
          )}`
        : '',
);

function open(person: Person | null) {
    editing.value = person;
    form.clearErrors();
    form.name = person?.name ?? '';
    form.email = person?.email ?? '';
    form.role = person?.role ?? 'technician';
    form.team_id = null;
    formOpen.value = true;
}

function save() {
    form.transform((data) => ({
        ...data,
        team_id: data.role === 'technician' ? data.team_id : null,
    })).submit(editing.value ? update(editing.value.id) : store(), {
        preserveScroll: true,
        onSuccess: () => (formOpen.value = false),
    });
}

function reset() {
    if (resetting.value) {
        resetForm.submit(resetPassword(resetting.value.id), {
            onSuccess: () => (resetting.value = null),
        });
    }
}
</script>

<template>
    <Head :title="t('staff.title')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('nav.company')"
            :title="t('staff.title')"
            :subtitle="t('staff.subtitle')"
        >
            <template #actions>
                <Button data-test="add-staff" @click="open(null)">
                    <UserPlus class="size-4" aria-hidden="true" />
                    {{ t('staff.add') }}
                </Button>
            </template>
        </DashboardHeader>

        <div
            v-if="credentials"
            class="grid gap-3 rounded-lg bg-primary/10 p-4 dark:bg-primary/25"
            role="status"
            data-test="new-credentials"
        >
            <p class="text-sm font-medium">
                {{ t('staff.passwordReady', { name: credentials.name }) }}
            </p>
            <CopyField
                :label="t('staff.temporaryPassword')"
                :value="credentials.password"
            />
            <Button as-child class="w-full sm:w-fit">
                <a
                    :href="whatsappHref"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ t('platform.invitations.sendWhatsapp') }}
                </a>
            </Button>
        </div>

        <DashboardEmptyState
            v-if="props.staff.length === 0"
            :icon="Users"
            :title="t('staff.emptyTitle')"
            :description="t('staff.emptyDescription')"
        />
        <Card v-else>
            <CardContent>
                <ul class="divide-y">
                    <li
                        v-for="person in props.staff"
                        :key="person.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0"
                        data-test="person"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="flex flex-wrap items-center gap-2">
                                <bdi class="font-medium">{{ person.name }}</bdi>
                                <Badge variant="secondary">
                                    {{ t(`roles.${person.role}.short`) }}
                                </Badge>
                                <Badge
                                    v-if="person.password !== 'own'"
                                    variant="outline"
                                >
                                    {{ t(`staff.password.${person.password}`) }}
                                </Badge>
                            </p>
                            <p
                                class="flex flex-wrap gap-x-3 text-sm text-muted-foreground"
                            >
                                <bdi class="min-w-0 break-words">{{
                                    person.email
                                }}</bdi>
                                <bdi class="min-w-0 break-words">{{
                                    person.team ?? t('staff.noTeam')
                                }}</bdi>
                            </p>
                        </div>
                        <div class="flex gap-1">
                            <Button
                                variant="ghost"
                                size="icon"
                                :aria-label="
                                    t('staff.editFor', { name: person.name })
                                "
                                :title="t('common.edit')"
                                @click="open(person)"
                            >
                                <Pencil class="size-4" aria-hidden="true" />
                            </Button>
                            <Button
                                variant="ghost"
                                size="icon"
                                :aria-label="
                                    t('staff.resetFor', { name: person.name })
                                "
                                :title="t('staff.reset')"
                                @click="resetting = person"
                            >
                                <KeyRound class="size-4" aria-hidden="true" />
                            </Button>
                        </div>
                    </li>
                </ul>
            </CardContent>
        </Card>

        <Dialog v-model:open="formOpen">
            <AppDialogContent
                :title="editing ? t('staff.edit') : t('staff.add')"
                :description="editing ? undefined : t('staff.addDescription')"
            >
                <form class="grid gap-4" @submit.prevent="save">
                    <FormField
                        id="name"
                        :label="t('settings.profile.name')"
                        :error="form.errors.name"
                    >
                        <Input
                            id="name"
                            v-model="form.name"
                            required
                            maxlength="255"
                            autocomplete="off"
                        />
                    </FormField>
                    <FormField
                        id="email"
                        :label="t('auth.login.emailLabel')"
                        :hint="t('staff.emailHint')"
                        :error="form.errors.email"
                    >
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            dir="ltr"
                            required
                            autocomplete="off"
                        />
                    </FormField>
                    <template v-if="!editing">
                        <FormField
                            id="role"
                            :label="t('staff.role')"
                            :error="form.errors.role"
                        >
                            <FormSelect
                                id="role"
                                v-model="form.role"
                                :options="roles"
                            />
                        </FormField>
                        <FormField
                            v-if="form.role === 'technician' && teams.length"
                            id="team_id"
                            :label="t('workOrders.team')"
                            :optional="t('auth.register.optional')"
                            :error="form.errors.team_id"
                        >
                            <FormSelect
                                id="team_id"
                                v-model="form.team_id"
                                :placeholder="t('staff.noTeam')"
                                :options="teams"
                            />
                        </FormField>
                    </template>
                    <DialogFooter>
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            data-test="save-staff"
                        >
                            <Spinner v-if="form.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </AppDialogContent>
        </Dialog>

        <Dialog
            :open="resetting !== null"
            @update:open="(isOpen) => !isOpen && (resetting = null)"
        >
            <AppDialogContent
                :title="t('staff.reset')"
                :description="
                    t('staff.resetDescription', {
                        name: resetting?.name ?? '',
                    })
                "
            >
                <DialogFooter>
                    <Button
                        :disabled="resetForm.processing"
                        data-test="confirm-reset"
                        @click="reset"
                    >
                        <Spinner v-if="resetForm.processing" />
                        {{ t('staff.reset') }}
                    </Button>
                </DialogFooter>
            </AppDialogContent>
        </Dialog>
    </div>
</template>
