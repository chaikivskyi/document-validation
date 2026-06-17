<?php

namespace App\Application\Document\ValidateDocument;

use App\Domain\Document\DocumentId;
use App\Domain\Document\DocumentRepositoryInterface;
use App\Domain\Document\Validation\DocumentValidator;
use App\Domain\Document\Validation\ValidationResult;

final class ValidateDocumentHandler
{
    public function __construct(
        private readonly DocumentRepositoryInterface $documents,
        private readonly DocumentValidator $validator,
    ) {}

    public function handle(ValidateDocumentCommand $command): ValidationResult
    {
        $document = $this->documents->get(new DocumentId($command->documentId));

        return $this->validator->validate($document);
    }
}
