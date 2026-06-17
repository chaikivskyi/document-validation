<?php

namespace App\Domain\Tenant;

use App\Domain\Common\EntityNotFoundException;

class TenantNotFoundException extends EntityNotFoundException
{
    public static function fromId(TenantId $id): self
    {
        return self::createFromId('Tenant', (string) $id);
    }
}
