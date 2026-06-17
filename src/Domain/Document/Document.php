<?php

namespace App\Domain\Document;

use App\Domain\Tenant\TenantId;

final class Document
{
    public function __construct(
        private readonly DocumentId $id,
        private readonly TenantId $tenantId,
        private string $content,
        private Metadata $metadata,
    ) {
    }

    public function getId(): DocumentId
    {
        return $this->id;
    }

    public function getTenantId(): TenantId
    {
        return $this->tenantId;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getMetadata(): Metadata
    {
        return $this->metadata;
    }
}
