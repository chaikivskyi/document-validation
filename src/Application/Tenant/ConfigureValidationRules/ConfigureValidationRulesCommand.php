<?php

namespace App\Application\Tenant\ConfigureValidationRules;

use App\Domain\Document\Validation\DocumentValidationRuleInterface;

final readonly class ConfigureValidationRulesCommand
{
    /**
     * @param list<DocumentValidationRuleInterface> $rules
     */
    public function __construct(
        public string $tenantId,
        public array $rules,
    ) {}
}
