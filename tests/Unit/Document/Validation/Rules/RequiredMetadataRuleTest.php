<?php

namespace Tests\Unit\Document\Validation\Rules;

use App\Domain\Document\Validation\Rules\RequiredMetadataRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Fixture\DocumentBuilder;

class RequiredMetadataRuleTest extends TestCase
{
    #[DataProvider('satisfiedMetadataProvider')]
    public function test_passes_when_required_keys_are_satisfied(array $requiredKeys, array $metadata): void
    {
        $rule = new RequiredMetadataRule($requiredKeys);

        $document = DocumentBuilder::aDocument()->withMetadata($metadata)->build();

        $this->assertSame([], $rule->validate($document));
    }

    public static function satisfiedMetadataProvider(): array
    {
        return [
            'all required keys present' => [['title', 'author'], ['title' => 'A', 'author' => 'B']],
            'no required keys' => [[], []],
            'a key present with a null value counts as present' => [['title'], ['title' => null]],
        ];
    }

    #[DataProvider('missingMetadataProvider')]
    public function test_reports_missing_required_keys(array $requiredKeys, array $metadata, array $expectedErrors): void
    {
        $rule = new RequiredMetadataRule($requiredKeys);

        $document = DocumentBuilder::aDocument()->withMetadata($metadata)->build();

        $this->assertSame($expectedErrors, $rule->validate($document));
    }

    public static function missingMetadataProvider(): array
    {
        return [
            'a single missing key is reported' => [
                ['title', 'author'],
                ['title' => 'A'],
                ["Missing required metadata field: 'author'."],
            ],
            'every missing key is reported' => [
                ['title', 'author'],
                [],
                [
                    "Missing required metadata field: 'title'.",
                    "Missing required metadata field: 'author'.",
                ],
            ],
        ];
    }
}
