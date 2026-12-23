<script setup lang="ts">
import {
    Building2,
    CircleCheck,
    ClipboardCheck,
    Play,
    Square,
    Wrench,
} from '@lucide/vue';
import { onBeforeUnmount, onMounted, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import { buttonVariants } from '@/components/ui/button';
import {
    useWorkflowExample,
    type WorkflowLine,
} from '@/composables/useWorkflowExample';

const { t } = useI18n();
const { step, isRunning, isStartedByUser, run, stop } = useWorkflowExample();

const nodes = [
    { key: 'create', name: 'roles.company_admin.name', icon: Building2 },
    { key: 'assign', name: 'roles.follow_up.name', icon: ClipboardCheck },
    { key: 'work', name: 'roles.technician.name', icon: Wrench },
    { key: 'review', name: 'roles.follow_up.name', icon: ClipboardCheck },
    {
        key: 'approved',
        name: 'landing.workflow.status.approved',
        icon: CircleCheck,
    },
] as const;

// The same five lines, drawn for a phone and for a wide screen.
const drawings: {
    class: string;
    viewBox: string;
    lines: Record<WorkflowLine, string>;
    arrow: string;
}[] = [
    {
        class: 'h-126 w-32 lg:hidden',
        viewBox: '0 0 128 504',
        lines: {
            new: 'M28 56V108',
            assigned: 'M28 164C28 194 100 186 100 216',
            submitted: 'M100 272C100 312 28 300 28 340',
            returned: 'M56 368C104 368 118 340 118 276',
            approved: 'M28 396V448',
        },
        arrow: 'M113 282L118 275L123 282',
    },
    {
        class: 'hidden size-full lg:block',
        viewBox: '0 0 1104 352',
        lines: {
            new: 'M131 108H294',
            assigned: 'M366 108C466 108 416 268 516 268',
            submitted: 'M588 268C688 268 638 108 738 108',
            returned: 'M774 144C774 240 720 292 592 292',
            approved: 'M810 108H973',
        },
        arrow: 'M598 287L591 292L598 297',
    },
];

const lineKeys = Object.keys(drawings[0].lines) as WorkflowLine[];

const canvas = useTemplateRef<HTMLElement>('canvas');
let observer: IntersectionObserver | undefined;

function play(byUser: boolean): void {
    observer?.disconnect();
    run(byUser);
}

// Plays once by itself when the visitor reaches it, unless they asked for less motion.
onMounted(() => {
    if (
        !canvas.value ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    observer = new IntersectionObserver(
        ([entry]) => entry.isIntersecting && play(false),
        { threshold: 0.6 },
    );
    observer.observe(canvas.value);
});

onBeforeUnmount(() => {
    stop();
    observer?.disconnect();
});
</script>

<template>
    <div>
        <div ref="canvas" class="relative lg:h-88">
            <svg
                v-for="drawing in drawings"
                :key="drawing.viewBox"
                :viewBox="drawing.viewBox"
                :class="drawing.class"
                class="absolute start-0 top-0 rtl:-scale-x-100"
                preserveAspectRatio="none"
                fill="none"
                stroke-width="2"
                aria-hidden="true"
            >
                <path :d="drawing.arrow" class="stroke-line" />
                <template v-for="key in lineKeys" :key="key">
                    <path
                        :d="drawing.lines[key]"
                        class="stroke-line"
                        :class="{ dashed: key === 'returned' }"
                    />
                    <path
                        v-if="step?.lit.includes(key)"
                        :d="drawing.lines[key]"
                        :pathLength="key === 'returned' ? undefined : 1"
                        :class="
                            key === 'returned'
                                ? 'dashed flow stroke-destructive'
                                : 'draw stroke-(color:--brand-sky)'
                        "
                    />
                </template>
            </svg>

            <ol>
                <li
                    v-for="node in nodes"
                    :key="node.key"
                    :class="[
                        `node-${node.key}`,
                        node.key === 'work'
                            ? 'lg:flex-col'
                            : 'lg:flex-col-reverse',
                    ]"
                    class="node relative flex h-14 items-center gap-4 lg:absolute lg:h-auto lg:gap-3 lg:text-center"
                >
                    <span
                        class="tile relative grid size-14 shrink-0 place-items-center rounded-xl border-2 border-input bg-card transition-[border-color,box-shadow] duration-300 lg:size-18"
                        :class="{
                            'is-active': step?.node === node.key,
                            'is-returned':
                                step?.key === 'returned' && node.key === 'work',
                        }"
                    >
                        <component
                            :is="node.icon"
                            class="size-6 lg:size-7"
                            :class="
                                node.key === 'approved'
                                    ? 'text-success'
                                    : 'text-highlight'
                            "
                            stroke-width="1.75"
                        />
                    </span>
                    <span
                        class="text bg-background text-sm leading-5 lg:px-1.5"
                    >
                        <strong class="block font-semibold">{{
                            t(node.name)
                        }}</strong>
                        <span class="text-muted-foreground">{{
                            t(`landing.workflow.actions.${node.key}`)
                        }}</span>
                    </span>
                </li>
            </ol>

            <span
                v-for="key in lineKeys"
                :key="key"
                :class="[
                    `label-${key}`,
                    step?.lit.includes(key)
                        ? key === 'returned'
                            ? 'text-destructive'
                            : 'text-highlight'
                        : 'text-muted-foreground',
                ]"
                class="label absolute rounded bg-background px-1.5 text-xs font-medium whitespace-nowrap transition-colors duration-300"
                aria-hidden="true"
                >{{ t(`landing.workflow.status.${key}`) }}</span
            >
        </div>

        <div class="mt-8 flex flex-col gap-3 lg:mt-12 lg:items-center">
            <p
                class="bg-background text-sm max-sm:min-h-10 lg:px-2"
                :class="
                    step?.key === 'returned'
                        ? 'text-destructive'
                        : 'text-foreground'
                "
                :aria-live="isStartedByUser ? 'polite' : 'off'"
            >
                {{
                    step
                        ? t(`landing.workflow.steps.${step.key}`)
                        : t('landing.workflow.hint')
                }}
            </p>
            <button
                type="button"
                :class="buttonVariants({ variant: 'outline', size: 'lg' })"
                class="self-start lg:self-center"
                @click="isRunning ? stop() : play(true)"
            >
                <Square v-if="isRunning" class="size-3.5 fill-current" />
                <Play v-else class="size-3.5 fill-current" />
                {{
                    isRunning
                        ? t('landing.workflow.stop')
                        : t('landing.workflow.run')
                }}
            </button>
        </div>
    </div>
</template>

<style scoped>
.stroke-line {
    stroke: var(--input);
}

.dashed {
    stroke-dasharray: 5 5;
}

.draw {
    stroke-dasharray: 1;
    animation: draw 0.8s ease-out;
}

.flow {
    animation: flow 0.8s linear;
}

@keyframes draw {
    from {
        stroke-dashoffset: 1;
    }
}

@keyframes flow {
    from {
        stroke-dashoffset: 40;
    }
}

@media (prefers-reduced-motion: reduce) {
    .draw,
    .flow {
        animation: none;
    }
}

/* The small dots where a line enters and leaves a step */
.tile::before,
.tile::after {
    content: '';
    position: absolute;
    inset-inline-start: calc(50% - 4px);
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: var(--input);
}

.tile::before {
    top: -5px;
}

.tile::after {
    bottom: -5px;
}

.node-create .tile::before,
.node-approved .tile::after {
    display: none;
}

.is-active {
    border-color: var(--brand-sky);
    box-shadow: 0 0 0 5px color-mix(in srgb, var(--brand-sky) 18%, transparent);
}

.is-returned {
    border-color: var(--destructive);
    box-shadow: 0 0 0 5px
        color-mix(in srgb, var(--destructive) 18%, transparent);
}

.node-approved .is-active {
    border-color: var(--success);
    box-shadow: 0 0 0 5px color-mix(in srgb, var(--success) 18%, transparent);
}

.node {
    margin-block-end: 3.25rem;
}

.node-work {
    margin-inline-start: 4.5rem;
    margin-block-end: 4.25rem;
}

.node-approved {
    margin-block-end: 0;
}

/* The start step is round on one side */
.node-create .tile {
    border-start-start-radius: 1.75rem;
    border-end-start-radius: 1.75rem;
}

/* On a phone the texts line up beside the drawing */
.text {
    position: absolute;
    inset-inline-start: 9rem;
}

.node-work .text {
    inset-inline-start: 4.5rem;
}

/* Each label is centered on its line */
.label {
    inset-inline-start: var(--x);
    top: var(--y);
    translate: -50% -50%;
}

[dir='rtl'] .label {
    translate: 50% -50%;
}

.label-new {
    --x: 1.75rem;
    --y: 5.125rem;
}

.label-assigned {
    --x: 4rem;
    --y: 11.875rem;
}

.label-submitted {
    --x: 3.5rem;
    --y: 19.125rem;
}

.label-approved {
    --x: 1.75rem;
    --y: 26.375rem;
}

.label-returned,
[dir='rtl'] .label-returned {
    --x: 7.625rem;
    --y: 19.5rem;
    translate: 0 -50%;
}

@media (min-width: 64rem) {
    .node {
        width: 12rem;
        margin: 0;
        inset-inline-start: var(--x);
        bottom: 13rem;
        translate: -50% 0;
    }

    [dir='rtl'] .node {
        translate: 50% 0;
    }

    .node-create {
        --x: 8.605%;
    }

    .node-assign {
        --x: 29.891%;
    }

    .node-work {
        --x: 50%;
        top: 14.5rem;
        bottom: auto;
    }

    .node-review {
        --x: 70.109%;
    }

    .node-approved {
        --x: 91.395%;
    }

    .text,
    .node-work .text {
        position: static;
    }

    .tile::before,
    .tile::after {
        top: calc(50% - 4px);
        bottom: auto;
    }

    .tile::before {
        inset-inline-start: -5px;
    }

    .tile::after {
        inset-inline-start: auto;
        inset-inline-end: -5px;
    }

    .label-new {
        --x: 19.25%;
        --y: 6.75rem;
    }

    .label-assigned {
        --x: 39.95%;
        --y: 11.75rem;
    }

    .label-submitted {
        --x: 60.05%;
        --y: 11.75rem;
    }

    .label-approved {
        --x: 80.75%;
        --y: 6.75rem;
    }

    .label-returned,
    [dir='rtl'] .label-returned {
        --x: 68%;
        --y: 15.25rem;
    }
}
</style>
