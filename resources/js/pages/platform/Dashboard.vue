<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { Building2, MailPlus } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import CopyField from '@/components/CopyField.vue';
import InputError from '@/components/InputError.vue';
import DashboardEmptyState from '@/components/itcms/DashboardEmptyState.vue';
import DashboardHeader from '@/components/itcms/DashboardHeader.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useDates } from '@/composables/useDates';
import { useKeptFlash } from '@/composables/useKeptFlash';
import { destroy, store } from '@/routes/platform/invitations';

const props = defineProps<{
    invitations: {
        id: number;
        email: string | null;
        status: 'waiting' | 'used' | 'expired';
        company: string | null;
        expires_at: string;
    }[];
    companies: {
        id: number;
        name: string;
        users: number;
        work_orders: number;
        open_work_orders: number;
        registered_at: string | null;
    }[];
}>();

const { t } = useI18n();
const { date } = useDates();

// The server cannot show the link again, so it stays while it still works.
const newest = useKeptFlash('invitation');
const created = computed(() =>
    props.invitations.some(
        ({ email, status }) =>
            email === newest.value?.email && status === 'waiting',
    )
        ? newest.value
        : undefined,
);
const whatsappHref = computed(() =>
    created.value
        ? `https://wa.me/?text=${encodeURIComponent(
              t('platform.invitations.whatsappMessage', {
                  link: created.value.link,
              }),
          )}`
        : '',
);

const statusVariants = {
    waiting: 'default',
    used: 'secondary',
    expired: 'outline',
} as const;
</script>

<template>
    <Head :title="t('platform.title')" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <DashboardHeader
            :eyebrow="t('platform.eyebrow')"
            :title="t('platform.title')"
            :subtitle="t('platform.subtitle')"
        />

        <Card>
            <CardHeader>
                <CardTitle>{{ t('platform.invitations.newTitle') }}</CardTitle>
                <CardDescription>
                    {{ t('platform.invitations.newDescription') }}
                </CardDescription>
            </CardHeader>
            <CardContent class="grid gap-4">
                <Form
                    v-bind="store.form()"
                    reset-on-success
                    v-slot="{ errors, processing }"
                    class="grid gap-2"
                >
                    <Label for="email">
                        {{ t('platform.invitations.email') }}
                    </Label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            dir="ltr"
                            required
                            autocomplete="off"
                            placeholder="owner@example.com"
                            :aria-invalid="errors.email ? true : undefined"
                            :aria-describedby="
                                errors.email ? 'email-error' : undefined
                            "
                        />
                        <Button
                            type="submit"
                            :disabled="processing"
                            data-test="create-invitation"
                        >
                            <Spinner v-if="processing" />
                            <MailPlus
                                v-else
                                class="size-4"
                                aria-hidden="true"
                            />
                            {{ t('platform.invitations.create') }}
                        </Button>
                    </div>
                    <InputError id="email-error" :message="errors.email" />
                </Form>

                <div
                    v-if="created"
                    class="grid gap-3 rounded-lg bg-primary/10 p-4 dark:bg-primary/25"
                    role="status"
                    data-test="new-invitation"
                >
                    <p class="text-sm font-medium">
                        {{
                            t('platform.invitations.ready', {
                                email: created.email,
                            })
                        }}
                    </p>
                    <CopyField
                        :label="t('platform.invitations.link')"
                        :value="created.link"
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
            </CardContent>
        </Card>

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle>{{ t('platform.invitations.title') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <p
                        v-if="invitations.length === 0"
                        class="text-sm text-muted-foreground"
                    >
                        {{ t('platform.invitations.empty') }}
                    </p>
                    <ul v-else class="divide-y">
                        <li
                            v-for="invitation in invitations"
                            :key="invitation.id"
                            class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0"
                        >
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">
                                    <bdi>{{ invitation.email ?? '—' }}</bdi>
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{
                                        invitation.company ??
                                        t('platform.invitations.until', {
                                            date: date(invitation.expires_at),
                                        })
                                    }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <Badge
                                    :variant="statusVariants[invitation.status]"
                                >
                                    {{
                                        t(
                                            `platform.invitations.status.${invitation.status}`,
                                        )
                                    }}
                                </Badge>
                                <Button
                                    v-if="invitation.status === 'waiting'"
                                    variant="outline"
                                    size="sm"
                                    as-child
                                >
                                    <Link
                                        :href="destroy(invitation.id)"
                                        as="button"
                                        preserve-scroll
                                        :aria-label="
                                            t('platform.invitations.stopFor', {
                                                email: invitation.email ?? '',
                                            })
                                        "
                                    >
                                        {{ t('platform.invitations.stop') }}
                                    </Link>
                                </Button>
                            </div>
                        </li>
                    </ul>
                </CardContent>
            </Card>

            <DashboardEmptyState
                v-if="companies.length === 0"
                :icon="Building2"
                :title="t('platform.companies.emptyTitle')"
                :description="t('platform.companies.emptyDescription')"
            />
            <Card v-else>
                <CardHeader>
                    <CardTitle>
                        {{ t('platform.companies.title') }}
                        <span class="text-muted-foreground">
                            ({{ companies.length }})
                        </span>
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="divide-y">
                        <li
                            v-for="company in companies"
                            :key="company.id"
                            class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0"
                            data-test="company"
                        >
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">
                                    <bdi>{{ company.name }}</bdi>
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{
                                        t('platform.companies.registered', {
                                            date: date(company.registered_at),
                                        })
                                    }}
                                </p>
                            </div>
                            <div
                                class="shrink-0 text-end text-sm text-muted-foreground"
                            >
                                <p>
                                    {{
                                        t('platform.companies.users', {
                                            count: company.users,
                                        })
                                    }}
                                </p>
                                <p>
                                    {{
                                        t('platform.companies.workOrders', {
                                            open: company.open_work_orders,
                                            total: company.work_orders,
                                        })
                                    }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
