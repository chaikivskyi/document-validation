<?php

namespace Tests\Functional\Application\Document\ValidateDocument;

use App\Application\Document\ValidateDocument\ValidateDocumentCommand;
use App\Application\Document\ValidateDocument\ValidateDocumentHandler;
use App\Domain\Document\DocumentId;
use App\Domain\Document\DocumentNotFoundException;
use App\Domain\Document\DocumentRepositoryInterface;
use App\Domain\Document\Validation\DocumentValidationRuleInterface;
use App\Domain\Document\Validation\Rules\MaxSizeRule;
use App\Domain\Document\Validation\Rules\RequiredMetadataRule;
use App\Domain\Document\Validation\TenantValidationRuleRepositoryInterface;
use App\Domain\Document\Validation\TenantValidationRules;
use App\Domain\Document\Validation\ValidationResult;
use App\Domain\Tenant\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Fixture\DocumentBuilder;
use Tests\Functional\FunctionalTestCase;

class ValidateDocumentHandlerTest extends FunctionalTestCase
{
    #[DataProvider('validDocumentProvider')]
    public function test_returns_a_valid_result_when_the_document_passes(string $content, array $metadata, array $rules): void
    {
        $tenantId = $this->persistTenant();
        $documentId = $this->persistDocument($tenantId, $content, $metadata);
        $this->persistRules($tenantId, ...$rules);

        $result = $this->validate($documentId);

        $this->assertTrue($result->isValid());
        $this->assertSame([], $result->getErrors());
    }

    public static function validDocumentProvider(): array
    {
        return [
            'document satisfies its tenant rules' => [
                'a clean document',
                ['title' => 'Hello'],
                [new MaxSizeRule(100), new RequiredMetadataRule(['title'])],
            ],
            'tenant has no rules configured' => [
                'anything goes',
                [],
                [],
            ],
        ];
    }

    public function test_returns_the_collected_errors_when_the_document_breaks_rules(): void
    {
        $tenantId = $this->persistTenant();
        $documentId = $this->persistDocument($tenantId, 'far too long', []);
        $this->persistRules($tenantId, new MaxSizeRule(5), new RequiredMetadataRule(['title']));

        $result = $this->validate($documentId);

        $this->assertFalse($result->isValid());
        $this->assertSame([
            'Document content exceeds maximum size of 5 characters.',
            "Missing required metadata field: 'title'.",
        ], $result->getErrors());
    }

    public function test_rejects_an_unknown_document(): void
    {
        $this->expectException(DocumentNotFoundException::class);

        $this->validate(new DocumentId(self::UNKNOWN_ID));
    }

    /**
     * @param array<string, mixed> $metadata
     */
    private function persistDocument(TenantId $tenantId, string $content, array $metadata): DocumentId
    {
        $document = DocumentBuilder::aDocument()
            ->forTenant((string) $tenantId)
            ->withContent($content)
            ->withMetadata($metadata)
            ->build();

        $this->container->get(DocumentRepositoryInterface::class)->save($document);

        return $document->getId();
    }

    private function persistRules(TenantId $tenantId, DocumentValidationRuleInterface ...$rules): void
    {
        $this->container->get(TenantValidationRuleRepositoryInterface::class)->save(
            new TenantValidationRules($tenantId, $rules),
        );
    }

    private function validate(DocumentId $documentId): ValidationResult
    {
        return $this->container->get(ValidateDocumentHandler::class)->handle(
            new ValidateDocumentCommand((string) $documentId),
        );
    }
}
