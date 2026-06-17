<?php

namespace App\Domain\Tenant;

interface TenantRepositoryInterface
{
    public function nextIdentity(): TenantId;

    public function get(TenantId $id): Tenant;

    public function save(Tenant $tenant): void;
}
