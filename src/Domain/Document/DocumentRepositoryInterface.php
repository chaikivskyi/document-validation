<?php

namespace App\Domain\Document;

interface DocumentRepositoryInterface
{
    public function nextIdentity(): DocumentId;

    public function get(DocumentId $id): Document;

    public function save(Document $document): void;
}
