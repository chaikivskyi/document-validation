<?php

namespace App\Domain\Document\Validation;

use InvalidArgumentException;

final readonly class ValidationResult
{
    /**
     * @param list<string> $errors
     */
    private function __construct(private array $errors) {}

    public static function success(): self
    {
        return new self([]);
    }

    /**
     * @param list<string> $errors
     */
    public static function withErrors(array $errors): self
    {
        if ($errors === []) {
            throw new InvalidArgumentException('A failed validation result must contain at least one error.');
        }

        return new self(array_values($errors));
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    /**
     * @return list<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
