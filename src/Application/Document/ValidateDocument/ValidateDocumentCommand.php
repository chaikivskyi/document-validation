<?php

namespace App\Application\Document\ValidateDocument;

final readonly class ValidateDocumentCommand
{
    public function __construct(public string $documentId) {}
}
