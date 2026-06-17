<?php

namespace Tests\Functional\Application\Tenant\ConfigureValidationRules;

use App\Application\Tenant\ConfigureValidationRules\ConfigureValidationRulesCommand;
use App\Application\Tenant\ConfigureValidationRules\ConfigureValidationRulesHandler;
use App\Domain\Document\Validation\Rules\MaxSizeRule;
use App\Domain\Document\Validation\Rules\RequiredMetadataRule;
use App\Domain\Document\Validation\TenantValidationRuleRepositoryInterface;
use App\Domain\Tenant\TenantNotFoundException;
use Tests\Functional\FunctionalTestCase;

class ConfigureValidationRulesHandlerTest extends FunctionalTestCase
{
    public function test_persists_the_rules_for_an_existing_tenant(): void
    {
        $tenantId = $this->persistTenant();
        $rules = [new MaxSizeRule(10), new RequiredMetadataRule(['title'])];

        $this->container->get(ConfigureValidationRulesHandler::class)->handle(
            new ConfigureValidationRulesCommand((string) $tenantId, $rules),
        );

        $stored = $this->container->get(TenantValidationRuleRepositoryInterface::class)->getByTenant($tenantId);

        $this->assertSame($rules, $stored->getRules());
    }

    public function test_rejects_configuration_for_an_unknown_tenant(): void
    {
        $this->expectException(TenantNotFoundException::class);

        $this->container->get(ConfigureValidationRulesHandler::class)->handle(
            new ConfigureValidationRulesCommand(self::UNKNOWN_ID, [new MaxSizeRule(10)]),
        );
    }
}
