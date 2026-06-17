<?php

namespace App\Domain\Document\Validation\Rules;

use App\Domain\Document\Document;
use App\Domain\Document\Validation\DocumentValidationRuleInterface;

final readonly class MaxSizeRule implements DocumentValidationRuleInterface
{
    public function __construct(private int $maxChars) {}

    public function validate(Document $document): array
    {
        if (mb_strlen($document->getContent()) > $this->maxChars) {
            return [sprintf('Document content exceeds maximum size of %d characters.', $this->maxChars)];
        }

        return [];
    }
}
