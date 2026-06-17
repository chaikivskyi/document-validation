<?php

namespace App\Infrastructure\Container;

use App\Domain\Document\DocumentRepositoryInterface;
use App\Domain\Document\Validation\TenantValidationRuleRepositoryInterface;
use App\Domain\Tenant\TenantRepositoryInterface;
use App\Infrastructure\Repository\InMemoryDocumentRepository;
use App\Infrastructure\Repository\InMemoryTenantRepository;
use App\Infrastructure\Repository\InMemoryTenantValidationRuleRepository;

final class ContainerFactory
{
    public static function create(): Container
    {
        $container = new Container();

        $container->set(
            TenantRepositoryInterface::class,
            static fn (): TenantRepositoryInterface => new InMemoryTenantRepository(),
        );
        $container->set(
            DocumentRepositoryInterface::class,
            static fn (): DocumentRepositoryInterface => new InMemoryDocumentRepository(),
        );
        $container->set(
            TenantValidationRuleRepositoryInterface::class,
            static fn (): TenantValidationRuleRepositoryInterface => new InMemoryTenantValidationRuleRepository(),
        );

        return $container;
    }
}
