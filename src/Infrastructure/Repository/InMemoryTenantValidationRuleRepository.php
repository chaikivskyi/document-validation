<?php

namespace App\Infrastructure\Repository;

use App\Domain\Document\Validation\TenantValidationRuleRepositoryInterface;
use App\Domain\Document\Validation\TenantValidationRules;
use App\Domain\Tenant\TenantId;

class InMemoryTenantValidationRuleRepository implements TenantValidationRuleRepositoryInterface
{
    /**
     * @var array<string, TenantValidationRules>
     */
    private array $rulesByTenant = [];

    public function getByTenant(TenantId $tenantId): TenantValidationRules
    {
        $key = (string) $tenantId;

        return $this->rulesByTenant[$key]
            ?? new TenantValidationRules($tenantId, []);
    }

    public function save(TenantValidationRules $rules): void
    {
        $key = (string) $rules->getTenantId();

        $this->rulesByTenant[$key] = $rules;
    }
}
