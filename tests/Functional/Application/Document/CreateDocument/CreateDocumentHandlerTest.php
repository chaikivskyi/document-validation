<?php

namespace Tests\Functional\Application\Document\CreateDocument;

use App\Application\Document\CreateDocument\CreateDocumentCommand;
use App\Application\Document\CreateDocument\CreateDocumentHandler;
use App\Domain\Document\DocumentRepositoryInterface;
use App\Domain\Tenant\TenantNotFoundException;
use Tests\Functional\FunctionalTestCase;

class CreateDocumentHandlerTest extends FunctionalTestCase
{
    public function test_creates_and_persists_a_document_for_an_existing_tenant(): void
    {
        $tenantId = $this->persistTenant();

        $documentId = $this->container->get(CreateDocumentHandler::class)->handle(
            new CreateDocumentCommand((string) $tenantId, 'the content', ['title' => 'Hello']),
        );

        $document = $this->container->get(DocumentRepositoryInterface::class)->get($documentId);

        $this->assertSame((string) $documentId, (string) $document->getId());
        $this->assertSame((string) $tenantId, (string) $document->getTenantId());
        $this->assertSame('the content', $document->getContent());
        $this->assertSame('Hello', $document->getMetadata()->get('title'));
    }

    public function test_rejects_a_document_for_an_unknown_tenant(): void
    {
        $this->expectException(TenantNotFoundException::class);

        $this->container->get(CreateDocumentHandler::class)->handle(
            new CreateDocumentCommand(self::UNKNOWN_ID, 'the content', []),
        );
    }
}
