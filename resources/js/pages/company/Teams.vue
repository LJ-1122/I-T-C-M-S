<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2, UsersRound } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import AppDialogContent from '@/components/AppDialogContent.vue';
import FormField from '@/components/FormField.vue';
import FormSelect from '@/components/FormSelect.vue';
import InputError from '@/components/InputError.vue';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardAction,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Dialog, DialogFooter } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { index as staffIndex } from '@/routes/staff';
import { destroy, store, update } from '@/routes/teams';

type Team = { id: number; name: string; follow_up_id: number };

const props = defineProps<{
    teams: Team[];
    followUps: { id: number; name: string }[];
    technicians: { id: number; name: string; team_id: number | null }[];
}>();

const { t } = useI18n();

const editing = ref<Team | null>(null);
const formOpen = ref(false);
const deleting = ref<Team | null>(null);
const form = useForm<{
    name: string;
    follow_up_id: number | null;
    technician_ids: number[];
}>({ name: '', follow_up_id: null, technician_ids: [] });
const deleteForm = useForm<{ team?: string }>({});

const teamNames = computed(
    () => new Map(props.teams.map((team) => [team.id, team.name])),
);
const members = (team: Team) =>
    props.technicians.filter((technician) => technician.team_id === team.id);
const followUpName = (team: Team) =>
    props.followUps.find((person) => person.id === team.follow_up_id)?.name;

// A Follow-up leads one team, so those who lead another one are not offered.
const freeFollowUps = computed(() =>
    props.followUps.filter(
        (person) =>
            !props.teams.some(
                (team) =>
                    team.follow_up_id === person.id &&
                    team.id !== editing.value?.id,
            ),
    ),
);

function open(team: Team | null) {
    editing.value = team;
    form.clearErrors();
    form.name = team?.name ?? '';
    form.follow_up_id = team?.follow_up_id ?? null;
    form.technician_ids = team ? members(team).map(({ id }) => id) : [];
    formOpen.value = true;
}

function save() {
    form.submit(editing.value ? update(editing.value.id) : store(), {
        preserveScroll: true,
        onSuccess: () => (formOpen.value = false),
    });
}

function askToDelete(team: Team) {
    deleteForm.clearErrors();
    deleting.value = team;
}

function remove() {
    if (deleting.value) {
        deleteForm.submit(destroy(deleting.value.id), {
            onSuccess: () => (deleting.value = null),
        });
    }
}
</script>

<template>
    <Head :title="t('teams.title')" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('nav.company')"
            :title="t('teams.title')"
            :subtitle="t('teams.subtitle')"
        >
            <template #actions>
                <Button
                    v-if="followUps.length"
                    data-test="add-team"
                    @click="open(null)"
                >
                    <Plus class="size-4" aria-hidden="true" />
                    {{ t('teams.add') }}
                </Button>
            </template>
        </DashboardHeader>

        <template v-if="teams.length === 0">
            <DashboardEmptyState
                :icon="UsersRound"
                :title="t('teams.emptyTitle')"
                :description="
                    followUps.length
                        ? t('teams.emptyDescription')
                        : t('teams.needFollowUp')
                "
            />
            <Button v-if="!followUps.length" as-child class="mx-auto">
                <Link :href="staffIndex()">{{ t('staff.add') }}</Link>
            </Button>
        </template>

        <div
            v-else
            class="grid items-start gap-4 md:grid-cols-2 xl:grid-cols-3"
        >
            <Card v-for="team in teams" :key="team.id" data-test="team">
                <CardHeader>
                    <CardTitle>
                        <bdi>{{ team.name }}</bdi>
                    </CardTitle>
                    <CardDescription>
                        {{ t('roles.follow_up.short') }}:
                        <bdi>{{ followUpName(team) }}</bdi>
                    </CardDescription>
                    <CardAction class="flex gap-1">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="
                                t('teams.editFor', { name: team.name })
                            "
                            :title="t('common.edit')"
                            @click="open(team)"
                        >
                            <Pencil class="size-4" aria-hidden="true" />
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="
                                t('teams.deleteFor', { name: team.name })
                            "
                            :title="t('common.delete')"
                            @click="askToDelete(team)"
                        >
                            <Trash2 class="size-4" aria-hidden="true" />
                        </Button>
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <ul v-if="members(team).length" class="space-y-1 text-sm">
                        <li v-for="person in members(team)" :key="person.id">
                            <bdi>{{ person.name }}</bdi>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-muted-foreground">
                        {{ t('teams.noTechnicians') }}
                    </p>
                </CardContent>
            </Card>
        </div>

        <Dialog v-model:open="formOpen">
            <AppDialogContent
                :title="editing ? t('teams.edit') : t('teams.add')"
                :description="t('teams.formDescription')"
            >
                <form class="grid gap-4" @submit.prevent="save">
                    <FormField
                        id="name"
                        :label="t('teams.name')"
                        :error="form.errors.name"
                    >
                        <Input
                            id="name"
                            v-model="form.name"
                            required
                            maxlength="100"
                            autocomplete="off"
                        />
                    </FormField>
                    <FormField
                        id="follow_up_id"
                        :label="t('roles.follow_up.short')"
                        :error="form.errors.follow_up_id"
                    >
                        <FormSelect
                            id="follow_up_id"
                            v-model="form.follow_up_id"
                            required
                            :placeholder="t('common.choose')"
                            :options="freeFollowUps"
                        />
                    </FormField>
                    <fieldset
                        class="grid gap-2"
                        :aria-describedby="
                            form.errors.technician_ids
                                ? 'technicians-error'
                                : undefined
                        "
                    >
                        <legend class="mb-2 text-sm font-medium">
                            {{ t('teams.technicians') }}
                        </legend>
                        <p
                            v-if="technicians.length === 0"
                            class="text-sm text-muted-foreground"
                        >
                            {{ t('teams.noTechnicians') }}
                        </p>
                        <label
                            v-for="person in technicians"
                            :key="person.id"
                            class="flex items-center gap-3 rounded-md border p-3 text-sm has-checked:border-primary has-checked:bg-primary/5"
                        >
                            <input
                                v-model="form.technician_ids"
                                type="checkbox"
                                :value="person.id"
                                class="size-4 accent-primary"
                            />
                            <bdi class="flex-1">{{ person.name }}</bdi>
                            <span
                                v-if="
                                    person.team_id &&
                                    person.team_id !== editing?.id
                                "
                                class="text-xs text-muted-foreground"
                            >
                                {{
                                    t('teams.nowIn', {
                                        team: teamNames.get(person.team_id),
                                    })
                                }}
                            </span>
                        </label>
                        <InputError
                            id="technicians-error"
                            :message="form.errors.technician_ids"
                        />
                    </fieldset>
                    <DialogFooter>
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            data-test="save-team"
                        >
                            <Spinner v-if="form.processing" />
                            {{ t('common.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </AppDialogContent>
        </Dialog>

        <Dialog
            :open="deleting !== null"
            @update:open="(isOpen) => !isOpen && (deleting = null)"
        >
            <AppDialogContent
                :title="t('teams.delete')"
                :description="
                    t('teams.deleteQuestion', { name: deleting?.name ?? '' })
                "
            >
                <InputError :message="deleteForm.errors.team" />
                <DialogFooter>
                    <Button
                        variant="destructive"
                        :disabled="deleteForm.processing"
                        data-test="confirm-delete"
                        @click="remove"
                    >
                        {{ t('common.delete') }}
                    </Button>
                </DialogFooter>
            </AppDialogContent>
        </Dialog>
    </div>
</template>
