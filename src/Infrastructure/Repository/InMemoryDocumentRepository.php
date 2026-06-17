<?php

namespace App\Infrastructure\Repository;

use App\Domain\Document\Document;
use App\Domain\Document\DocumentId;
use App\Domain\Document\DocumentNotFoundException;
use App\Domain\Document\DocumentRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class InMemoryDocumentRepository implements DocumentRepositoryInterface
{
    /**
     * @var array<string, Document>
     */
    private array $documents = [];

    public function nextIdentity(): DocumentId
    {
        return new DocumentId((string) Uuid::v7());
    }

    public function get(DocumentId $id): Document
    {
        $key = (string) $id;

        if (!array_key_exists($key, $this->documents)) {
            throw DocumentNotFoundException::fromId($id);
        }

        return $this->documents[$key];
    }

    public function save(Document $document): void
    {
        $key = (string) $document->getId();

        $this->documents[$key] = $document;
    }
}
