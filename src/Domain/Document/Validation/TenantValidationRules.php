<?php

namespace App\Domain\Document\Validation;

use App\Domain\Tenant\TenantId;

final class TenantValidationRules
{
    /**
     * @param list<DocumentValidationRuleInterface> $rules
     */
    public function __construct(
        private readonly TenantId $tenantId,
        private readonly array $rules,
    ) {}

    public function getTenantId(): TenantId
    {
        return $this->tenantId;
    }

    /**
     * @return list<DocumentValidationRuleInterface>
     */
    public function getRules(): array
    {
        return $this->rules;
    }
}
