<?php

namespace App\Domain\Document\Validation;

use App\Domain\Document\Document;

final class DocumentValidator
{
    public function __construct(
        private readonly TenantValidationRuleRepositoryInterface $ruleRepository
    ) {}

    public function validate(Document $document): ValidationResult
    {
        $rules = $this->ruleRepository->getByTenant($document->getTenantId())->getRules();
        $errors = [];

        foreach ($rules as $rule) {
            $errors = [...$errors, ...$rule->validate($document)];
        }

        return $errors === []
            ? ValidationResult::success()
            : ValidationResult::withErrors($errors);
    }
}
