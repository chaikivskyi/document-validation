<?php

namespace App\Infrastructure\Repository;

use App\Domain\Tenant\Tenant;
use App\Domain\Tenant\TenantId;
use App\Domain\Tenant\TenantNotFoundException;
use App\Domain\Tenant\TenantRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class InMemoryTenantRepository implements TenantRepositoryInterface
{
    /**
     * @var array<string, Tenant>
     */
    private array $tenants = [];

    public function nextIdentity(): TenantId
    {
        return new TenantId((string) Uuid::v7());
    }

    public function get(TenantId $id): Tenant
    {
        $key = (string) $id;

        if (!array_key_exists($key, $this->tenants)) {
            throw TenantNotFoundException::fromId($id);
        }

        return $this->tenants[$key];
    }

    public function save(Tenant $tenant): void
    {
        $key = (string) $tenant->getId();

        $this->tenants[$key] = $tenant;
    }
}
