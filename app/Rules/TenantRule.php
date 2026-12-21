<?php

namespace App\Rules;

use App\Tenancy\CurrentTenant;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

/**
 * Laravel's exists and unique rules query the table directly and skip the
 * tenant scope. These versions add the current company's condition.
 */
class TenantRule
{
    /**
     * The value must exist in the table, in the current company.
     */
    public static function exists(string $table, string $column = 'id'): Exists
    {
        return Rule::exists($table, $column)->where('tenant_id', app(CurrentTenant::class)->id());
    }

    /**
     * The value must not exist in the table yet, in the current company. Other
     * companies may use the same value.
     */
    public static function unique(string $table, string $column = 'NULL'): Unique
    {
        return Rule::unique($table, $column)->where('tenant_id', app(CurrentTenant::class)->id());
    }
}
