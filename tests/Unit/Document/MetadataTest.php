<?php

namespace Tests\Unit\Document;

use App\Domain\Document\Metadata;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MetadataTest extends TestCase
{
    #[DataProvider('validCreationProvider')]
    public function test_creates_metadata(array $data): void
    {
        $metadata = new Metadata($data);

        $this->assertSame($data, $metadata->data);
    }

    #[DataProvider('invalidDataProvider')]
    public function test_throws_exception_if_any_key_is_not_a_string(array $data): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Metadata($data);
    }

    #[DataProvider('validDataProvider')]
    public function test_can_get_value_by_key(array $data, string $keyExists, string $keyMissed): void
    {
        $metadata = new Metadata($data);

        $keyExistsValue = $metadata->get($keyExists);
        $keyMissedValue = $metadata->get($keyMissed);

        $this->assertSame($data[$keyExists], $keyExistsValue);
        $this->assertNull($keyMissedValue);
    }

    #[DataProvider('validDataProvider')]
    public function test_can_has_value_by_key(array $data, string $keyExists, string $keyMissed): void
    {
        $metadata = new Metadata($data);

        $this->assertTrue($metadata->has($keyExists));
        $this->assertFalse($metadata->has($keyMissed));
    }

    public static function invalidDataProvider(): array
    {
        return [
            'int keys' => [['test', 'test2']],
            'mixed string and int keys' => [['valid' => 'x', 0 => 'y']],
        ];
    }

    public static function validDataProvider(): array
    {
        return [
            'simple string' => ['data' => ['test' => 'test'], 'keyExists' => 'test', 'keyMissed' => 'test2'],
            'array values'  => ['data' => ['test' => [123, 124, 'test']], 'keyExists' => 'test', 'keyMissed' => '1'],
            'nested arrays' => ['data' => ['test' => [123, 124, ['test2' => 'test']]], 'keyExists' => 'test', 'keyMissed' => 'test2'],
        ];
    }

    public static function validCreationProvider(): array
    {
        $derivedData = [];

        foreach (self::validDataProvider() as $testName => $payload) {
            $derivedData[$testName] = [
                'data' => $payload['data']
            ];
        }

        $derivedData['empty'] = ['data' => []];

        return $derivedData;
    }
}