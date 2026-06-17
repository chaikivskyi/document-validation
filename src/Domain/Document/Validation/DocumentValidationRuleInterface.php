<?php

namespace App\Domain\Document\Validation;

use App\Domain\Document\Document;

interface DocumentValidationRuleInterface
{
    /**
     * @return list<string>
     */
    public function validate(Document $document): array;
}
