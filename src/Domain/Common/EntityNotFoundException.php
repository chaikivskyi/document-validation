<?php

namespace App\Domain\Common;

use DomainException;

abstract class EntityNotFoundException extends DomainException
{
    protected static function createFromId(string $entityName, string|int $id): static
    {
        return new static(sprintf('%s with ID "%s" could not be found.', $entityName, $id));
    }
}
