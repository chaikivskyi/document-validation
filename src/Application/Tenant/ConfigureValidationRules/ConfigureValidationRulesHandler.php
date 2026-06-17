<?php

namespace App\Application\Tenant\ConfigureValidationRules;

use App\Domain\Document\Validation\TenantValidationRuleRepositoryInterface;
use App\Domain\Document\Validation\TenantValidationRules;
use App\Domain\Tenant\TenantId;
use App\Domain\Tenant\TenantRepositoryInterface;

final class ConfigureValidationRulesHandler
{
    public function __construct(
        private readonly TenantRepositoryInterface $tenants,
        private readonly TenantValidationRuleRepositoryInterface $ruleRepository,
    ) {}

    public function handle(ConfigureValidationRulesCommand $command): void
    {
        $tenantId = new TenantId($command->tenantId);
        $this->tenants->get($tenantId);

        $this->ruleRepository->save(new TenantValidationRules($tenantId, $command->rules));
    }
}
