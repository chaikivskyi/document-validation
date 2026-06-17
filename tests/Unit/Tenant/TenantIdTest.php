<?php

namespace Tests\Unit\Tenant;

use App\Domain\Tenant\TenantId;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TenantIdTest extends TestCase
{
    public function test_creates_valid_tenant_id(): void
    {
        $uuid = '123e4567-e89b-12d3-a456-426614174000';
        $tenantId = new TenantId($uuid);

        $this->assertSame($uuid, $tenantId->value);
    }

    #[DataProvider('invalidIdProvider')]
    public function test_validate_uuid($invalidUuid): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TenantId($invalidUuid);
    }

    public static function invalidIdProvider(): array
    {
        return [
            'empty string' => [''],
            'regular word' => ['not-a-uuid'],
            'too short' => ['123e4567-e89b-12d3-a456-42661417400'],
            'invalid characters (g)' => ['g23e4567-e89b-12d3-a456-426614174000'],
            'missing dashes' => ['123e4567e89b12d3a456426614174000'],
        ];
    }
}