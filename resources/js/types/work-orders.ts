/** The values of App\Enums\WorkOrderStatus, in the order of the life cycle. */
export const WORK_ORDER_STATUSES = [
    'new',
    'assigned',
    'in_progress',
    'submitted',
    'returned',
    'approved',
    'cancelled',
] as const;

export type WorkOrderStatus = (typeof WORK_ORDER_STATUSES)[number];

export type WorkOrderCounts = Record<WorkOrderStatus, number>;

export type WorkOrderRow = {
    id: number;
    number: number;
    title: string;
    status: WorkOrderStatus;
    job_type: string;
    team: string;
    technician: string | null;
    address: string;
    scheduled_for: string | null;
    is_late: boolean;
};

export type WorkOrderDetails = WorkOrderRow & {
    version: number;
    description: string | null;
    customer_name: string | null;
    customer_phone: string | null;
    team_id: number;
    technician_id: number | null;
    created_at: string;
};

export type WorkOrderRound = {
    id: number;
    /** Null for work that was never sent: another technician took over, or the work order was cancelled. */
    number: number | null;
    technician: string;
    notes: string | null;
    state: 'open' | 'submitted' | 'abandoned';
    submitted_at: string | null;
    photos: number[];
};

export type WorkOrderEvent = {
    id: number;
    type: string;
    user: string;
    from_status: WorkOrderStatus | null;
    to_status: WorkOrderStatus | null;
    technician: string | null;
    previous_technician: string | null;
    reason: string | null;
    edits: Record<string, { old: string | null; new: string | null }> | null;
    created_at: string;
};

export type TeamWithTechnicians = {
    id: number;
    name: string;
    technicians: { id: number; name: string }[];
};
