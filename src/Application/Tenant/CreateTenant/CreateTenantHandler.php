<?php

namespace App\Application\Tenant\CreateTenant;

use App\Domain\Tenant\Tenant;
use App\Domain\Tenant\TenantId;
use App\Domain\Tenant\TenantRepositoryInterface;

final class CreateTenantHandler
{
    public function __construct(
        private readonly TenantRepositoryInterface $tenants,
    ) {}

    public function handle(): TenantId
    {
        $tenantId = $this->tenants->nextIdentity();

        $this->tenants->save(new Tenant($tenantId));

        return $tenantId;
    }
}
