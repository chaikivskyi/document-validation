<?php

namespace App\Domain\Document;

use InvalidArgumentException;

final readonly class Metadata
{
    public function __construct(public array $data)
    {
        foreach ($this->data as $key => $value) {
            if (!is_string($key)) {
                throw new InvalidArgumentException('Metadata keys must be strings.');
            }
        }
    }

    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }
}
