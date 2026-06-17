<?php

namespace App\Domain\Tenant;

final class Tenant
{
    public function __construct(private TenantId $id) {}

    public function getId(): TenantId
    {
        return $this->id;
    }
}
