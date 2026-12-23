import { computed, ref } from 'vue';
import type en from '@/i18n/locales/en';

type Messages = (typeof en)['landing']['workflow'];

export type WorkflowNode = keyof Messages['actions'];
export type WorkflowLine = keyof Messages['status'];

export const STEP_MS = 2200;

export const steps: {
    key: keyof Messages['steps'];
    node: WorkflowNode;
    lit: WorkflowLine[];
}[] = [
    { key: 'created', node: 'create', lit: [] },
    { key: 'assigned', node: 'assign', lit: ['new'] },
    { key: 'working', node: 'work', lit: ['new', 'assigned'] },
    { key: 'submitted', node: 'review', lit: ['new', 'assigned', 'submitted'] },
    { key: 'returned', node: 'work', lit: ['new', 'assigned', 'returned'] },
    {
        key: 'resubmitted',
        node: 'review',
        lit: ['new', 'assigned', 'submitted'],
    },
    {
        key: 'approved',
        node: 'approved',
        lit: ['new', 'assigned', 'submitted', 'approved'],
    },
];

/** Moves one example work order through its steps, and keeps the last one. */
export function useWorkflowExample() {
    const position = ref(-1);
    const isRunning = ref(false);
    const isStartedByUser = ref(false);
    const step = computed<(typeof steps)[number] | undefined>(
        () => steps[position.value],
    );

    let timer: ReturnType<typeof setTimeout> | undefined;

    function next(): void {
        position.value += 1;

        if (position.value === steps.length - 1) {
            isRunning.value = false;

            return;
        }

        timer = setTimeout(next, STEP_MS);
    }

    function stop(): void {
        clearTimeout(timer);
        isRunning.value = false;
        position.value = -1;
    }

    function run(byUser: boolean): void {
        stop();
        isStartedByUser.value = byUser;
        isRunning.value = true;
        next();
    }

    return { step, isRunning, isStartedByUser, run, stop };
}
