<?php

namespace Tests\Unit\Document;

use App\Domain\Document\Document;
use App\Domain\Document\DocumentId;
use App\Domain\Document\Metadata;
use App\Domain\Tenant\TenantId;
use PHPUnit\Framework\TestCase;

class DocumentTest extends TestCase
{
    public function test_can_be_created_and_exposes_its_properties(): void
    {
        $documentId = new DocumentId('550e8400-e29b-41d4-a716-446655440000');
        $tenantId = new TenantId('123e4567-e89b-12d3-a456-426614174000');
        $content = 'Content';
        $metadata = new Metadata(['author' => 'John Doe', 'status' => 'draft']);

        $document = new Document(
            id: $documentId,
            tenantId: $tenantId,
            content: $content,
            metadata: $metadata,
        );

        $this->assertSame($documentId, $document->getId());
        $this->assertSame($tenantId, $document->getTenantId());
        $this->assertSame($content, $document->getContent());
        $this->assertSame($metadata, $document->getMetadata());
    }
}