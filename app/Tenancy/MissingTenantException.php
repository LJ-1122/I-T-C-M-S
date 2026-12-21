<?php

namespace App\Tenancy;

use RuntimeException;

/**
 * Thrown when tenant-scoped code runs without a company.
 */
class MissingTenantException extends RuntimeException {}
