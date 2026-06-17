<?php

namespace Tests\Fixture;

use App\Domain\Document\Document;
use App\Domain\Document\DocumentId;
use App\Domain\Document\Metadata;
use App\Domain\Tenant\TenantId;

final class DocumentBuilder
{
    private string $id = '22222222-2222-2222-2222-222222222222';
    private string $tenantId = '11111111-1111-1111-1111-111111111111';
    private string $content = 'content';

    /**
     * @var array<string, mixed>
     */
    private array $metadata = [];

    public static function aDocument(): self
    {
        return new self();
    }

    public function forTenant(string $tenantId): self
    {
        $clone = clone $this;
        $clone->tenantId = $tenantId;

        return $clone;
    }

    public function withContent(string $content): self
    {
        $clone = clone $this;
        $clone->content = $content;

        return $clone;
    }

    /**
     * @param array<string, mixed> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $clone = clone $this;
        $clone->metadata = $metadata;

        return $clone;
    }

    public function build(): Document
    {
        return new Document(
            new DocumentId($this->id),
            new TenantId($this->tenantId),
            $this->content,
            new Metadata($this->metadata),
        );
    }
}
