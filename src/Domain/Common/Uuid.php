<?php

namespace App\Domain\Common;

use InvalidArgumentException;
use Stringable;

abstract readonly class Uuid implements Stringable
{
    private const UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/';

    public string $value;

    public function __construct(string $value)
    {
        $value = strtolower($value);

        if (preg_match(self::UUID_PATTERN, $value) !== 1) {
            throw new InvalidArgumentException(sprintf('%s must be a valid UUID, "%s" given.', static::label(), $value));
        }

        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    private static function label(): string
    {
        $class = static::class;

        return substr($class, strrpos($class, '\\') + 1);
    }
}
