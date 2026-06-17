<?php

namespace Tests\Functional;

use App\Domain\Tenant\Tenant;
use App\Domain\Tenant\TenantId;
use App\Domain\Tenant\TenantRepositoryInterface;
use App\Infrastructure\Container\Container;
use App\Infrastructure\Container\ContainerFactory;
use PHPUnit\Framework\TestCase;

abstract class FunctionalTestCase extends TestCase
{
    protected const UNKNOWN_ID = '00000000-0000-0000-0000-000000000000';

    protected Container $container;

    protected function setUp(): void
    {
        $this->container = ContainerFactory::create();
    }

    /**
     * Seeds a persisted tenant directly through the repository, so each handler test
     * sets up its preconditions without depending on other handlers.
     */
    protected function persistTenant(): TenantId
    {
        $tenants = $this->container->get(TenantRepositoryInterface::class);
        $tenantId = $tenants->nextIdentity();
        $tenants->save(new Tenant($tenantId));

        return $tenantId;
    }
}
