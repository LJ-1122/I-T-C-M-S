<?php

namespace App\Enums;

enum WorkOrderEventType: string
{
    case Created = 'created';
    case Assigned = 'assigned';
    case Reassigned = 'reassigned';
    case TeamChanged = 'team_changed';
    case Edited = 'edited';
    case Started = 'started';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Returned = 'returned';
    case Cancelled = 'cancelled';
}
