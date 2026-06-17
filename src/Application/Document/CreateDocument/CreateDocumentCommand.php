<?php

namespace App\Application\Document\CreateDocument;

final readonly class CreateDocumentCommand
{
    /**
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public string $tenantId,
        public string $content,
        public array $metadata = [],
    ) {}
}
