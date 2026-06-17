<?php

namespace App\Application\Document\CreateDocument;

use App\Domain\Document\Document;
use App\Domain\Document\DocumentId;
use App\Domain\Document\DocumentRepositoryInterface;
use App\Domain\Document\Metadata;
use App\Domain\Tenant\TenantId;
use App\Domain\Tenant\TenantRepositoryInterface;

final class CreateDocumentHandler
{
    public function __construct(
        private readonly DocumentRepositoryInterface $documents,
        private readonly TenantRepositoryInterface $tenants,
    ) {}

    public function handle(CreateDocumentCommand $command): DocumentId
    {
        $tenantId = new TenantId($command->tenantId);
        $this->tenants->get($tenantId);

        $documentId = $this->documents->nextIdentity();

        $this->documents->save(new Document(
            $documentId,
            $tenantId,
            $command->content,
            new Metadata($command->metadata),
        ));

        return $documentId;
    }
}
