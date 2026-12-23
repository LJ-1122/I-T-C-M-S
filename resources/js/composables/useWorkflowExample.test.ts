import {
    afterEach,
    beforeEach,
    describe,
    expect,
    it,
    vi,
} from 'vite-plus/test';
import { STEP_MS, steps, useWorkflowExample } from './useWorkflowExample';

describe('the work order example', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('shows nothing until it runs', () => {
        const { step, isRunning } = useWorkflowExample();

        expect(step.value).toBeUndefined();
        expect(isRunning.value).toBe(false);
    });

    it('goes back to the technician once, then ends on the approval', () => {
        const { step, isRunning, run } = useWorkflowExample();
        const seen: string[] = [];

        run(true);

        for (let i = 0; i < steps.length; i++) {
            seen.push(`${step.value?.key}: ${step.value?.node}`);
            vi.advanceTimersByTime(STEP_MS);
        }

        expect(seen).toEqual([
            'created: create',
            'assigned: assign',
            'working: work',
            'submitted: review',
            'returned: work',
            'resubmitted: review',
            'approved: approved',
        ]);
        expect(isRunning.value).toBe(false);
        expect(vi.getTimerCount()).toBe(0);
        expect(step.value?.key).toBe('approved');
    });

    it('stops at once and leaves no timer behind', () => {
        const { step, isRunning, run, stop } = useWorkflowExample();

        run(true);
        vi.advanceTimersByTime(STEP_MS);
        stop();
        vi.advanceTimersByTime(STEP_MS * 3);

        expect(step.value).toBeUndefined();
        expect(isRunning.value).toBe(false);
        expect(vi.getTimerCount()).toBe(0);
    });

    it('starts over with one timer when it runs again', () => {
        const { step, run } = useWorkflowExample();

        run(false);
        vi.advanceTimersByTime(STEP_MS);
        run(true);

        expect(step.value?.key).toBe('created');
        expect(vi.getTimerCount()).toBe(1);
    });

    it('is read aloud only when the visitor starts it', () => {
        const { isStartedByUser, run } = useWorkflowExample();

        run(false);
        expect(isStartedByUser.value).toBe(false);

        run(true);
        expect(isStartedByUser.value).toBe(true);
    });
});
