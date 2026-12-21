<?php

namespace App\Enums;

/**
 * The three fixed roles of a company account. The values are the names in
 * the roles table, which a migration fills.
 */
enum CompanyRole: string
{
    case CompanyAdmin = 'company_admin';
    case FollowUp = 'follow_up';
    case Technician = 'technician';

    /**
     * The name of the route to this role's dashboard.
     */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::CompanyAdmin => 'dashboard.company-admin',
            self::FollowUp => 'dashboard.follow-up',
            self::Technician => 'dashboard.technician',
        };
    }
}
