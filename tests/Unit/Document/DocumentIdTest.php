<?php

namespace Tests\Unit\Document;

use App\Domain\Document\DocumentId;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DocumentIdTest extends TestCase
{
    public function test_creates_valid_document_id(): void
    {
        $uuid = '123e4567-e89b-12d3-a456-426614174000';
        $documentId = new DocumentId($uuid);

        $this->assertSame($uuid, $documentId->value);
    }

    #[DataProvider('invalidIdProvider')]
    public function test_validate_uuid($invalidUuid): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DocumentId($invalidUuid);
    }

    public function test_normalizes_value_to_lower_case(): void
    {
        $documentId = new DocumentId('123E4567-E89B-12D3-A456-426614174000');

        $this->assertSame('123e4567-e89b-12d3-a456-426614174000', $documentId->value);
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
