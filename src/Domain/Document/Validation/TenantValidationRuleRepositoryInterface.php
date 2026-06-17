<?php

namespace App\Domain\Document\Validation;

use App\Domain\Tenant\TenantId;

interface TenantValidationRuleRepositoryInterface
{
    public function getByTenant(TenantId $tenantId): TenantValidationRules;

    public function save(TenantValidationRules $rules): void;
}
