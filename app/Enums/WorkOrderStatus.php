<?php

namespace App\Enums;

/**
 * The life cycle of a work order. WorkOrderWorkflow is the only code that
 * moves a work order from one status to another.
 */
enum WorkOrderStatus: string
{
    case New = 'new';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Submitted = 'submitted';
    case Returned = 'returned';
    case Approved = 'approved';
    case Cancelled = 'cancelled';

    /**
     * Details, and the team, can change only before the technician starts.
     */
    public function isEditable(): bool
    {
        return in_array($this, [self::New, self::Assigned], true);
    }

    /**
     * A technician can be assigned or replaced, and the work order cancelled.
     */
    public function isAssignable(): bool
    {
        return in_array($this, [self::New, self::Assigned, self::InProgress, self::Returned], true);
    }

    /**
     * The technician can add photos and submit.
     */
    public function isInTheField(): bool
    {
        return in_array($this, [self::InProgress, self::Returned], true);
    }

    /**
     * Neither approved nor cancelled.
     *
     * @return array<int, self>
     */
    public static function open(): array
    {
        return [self::New, self::Assigned, self::InProgress, self::Submitted, self::Returned];
    }
}
