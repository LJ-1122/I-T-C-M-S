<?php

namespace App\Tenancy;

use LogicException;

/**
 * Thrown when code tries to write a row for another company, or to move a row
 * from one company to another.
 */
class TenantMismatchException extends LogicException {}
