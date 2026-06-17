<?php

namespace Tests\Unit\Document\Validation\Rules;

use App\Domain\Document\Validation\Rules\MaxSizeRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Fixture\DocumentBuilder;

class MaxSizeRuleTest extends TestCase
{
    #[DataProvider('contentWithinLimitProvider')]
    public function test_content_within_the_limit_passes(string $content, int $maxChars): void
    {
        $rule = new MaxSizeRule($maxChars);

        $document = DocumentBuilder::aDocument()->withContent($content)->build();

        $this->assertSame([], $rule->validate($document));
    }

    public static function contentWithinLimitProvider(): array
    {
        return [
            'shorter than the limit' => ['abc', 5],
            'exactly at the limit' => ['abcde', 5],
            'empty content' => ['', 0],
            'multibyte content is measured in characters, not bytes' => ['ééé', 3],
        ];
    }

    public function test_content_exceeding_the_limit_fails_with_a_message(): void
    {
        $rule = new MaxSizeRule(5);

        $document = DocumentBuilder::aDocument()->withContent('abcdef')->build();

        $this->assertSame(
            ['Document content exceeds maximum size of 5 characters.'],
            $rule->validate($document),
        );
    }
}
