<?php

namespace App\Domain\Document;

use App\Domain\Common\EntityNotFoundException;

class DocumentNotFoundException extends EntityNotFoundException
{
    public static function fromId(DocumentId $id): self
    {
        return self::createFromId('Document', (string) $id);
    }
}
