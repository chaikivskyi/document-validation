<?php

namespace Tests\Functional\Application\Tenant\CreateTenant;

use App\Application\Tenant\CreateTenant\CreateTenantHandler;
use App\Domain\Tenant\TenantRepositoryInterface;
use Tests\Functional\FunctionalTestCase;

class CreateTenantHandlerTest extends FunctionalTestCase
{
    public function test_creates_and_persists_a_new_tenant(): void
    {
        $tenantId = $this->container->get(CreateTenantHandler::class)->handle();

        $tenant = $this->container->get(TenantRepositoryInterface::class)->get($tenantId);

        $this->assertSame((string) $tenantId, (string) $tenant->getId());
    }
}
