<?php

namespace App\Domain\Document\Validation\Rules;

use App\Domain\Document\Document;
use App\Domain\Document\Validation\DocumentValidationRuleInterface;

final readonly class RequiredMetadataRule implements DocumentValidationRuleInterface
{
    /**
     * @param list<string> $requiredKeys
     */
    public function __construct(private array $requiredKeys) {}

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->requiredKeys as $key) {
            if (!$document->getMetadata()->has($key)) {
                $errors[] = sprintf("Missing required metadata field: '%s'.", $key);
            }
        }

        return $errors;
    }
}
