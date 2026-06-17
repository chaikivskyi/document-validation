<?php

namespace App\Domain\Tenant;

use InvalidArgumentException;
use Stringable;

final readonly class TenantId implements Stringable
{
    private const UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/';

    public string $value;

    public function __construct(string $value)
    {
        $value = strtolower($value);

        if (preg_match(self::UUID_PATTERN, $value) !== 1) {
            throw new InvalidArgumentException(sprintf('TenantId must be a valid UUID, "%s" given.', $value));
        }

        $this->value = $value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
