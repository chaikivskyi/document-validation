<?php

namespace App\Domain\Document\Validation\Rules;

use App\Domain\Document\Document;
use App\Domain\Document\Validation\DocumentValidationRuleInterface;

final readonly class ProhibitedWordsRule implements DocumentValidationRuleInterface
{
    /**
     * @param list<string> $prohibitedWords
     */
    public function __construct(private array $prohibitedWords) {}

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->prohibitedWords as $word) {
            if (mb_stripos($document->getContent(), $word) !== false) {
                $errors[] = sprintf("Document contains prohibited word: '%s'.", $word);
            }
        }

        return $errors;
    }
}
