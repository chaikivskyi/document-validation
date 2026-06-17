<?php

namespace Tests\Unit\Document\Validation\Rules;

use App\Domain\Document\Validation\Rules\ProhibitedWordsRule;
use PHPUnit\Framework\TestCase;
use Tests\Fixture\DocumentBuilder;

class ProhibitedWordsRuleTest extends TestCase
{
    public function test_content_without_prohibited_words_passes(): void
    {
        $rule = new ProhibitedWordsRule(['spam', 'forbidden']);

        $document = DocumentBuilder::aDocument()->withContent('a perfectly clean document')->build();

        $this->assertSame([], $rule->validate($document));
    }

    public function test_an_empty_prohibited_list_always_passes(): void
    {
        $rule = new ProhibitedWordsRule([]);

        $document = DocumentBuilder::aDocument()->withContent('anything goes')->build();

        $this->assertSame([], $rule->validate($document));
    }

    public function test_reports_each_prohibited_word_that_is_present(): void
    {
        $rule = new ProhibitedWordsRule(['spam', 'forbidden', 'cat']);

        $document = DocumentBuilder::aDocument()->withContent('this SPAM is forbidden in every category')->build();

        $this->assertSame([
            "Document contains prohibited word: 'spam'.",
            "Document contains prohibited word: 'forbidden'.",
            "Document contains prohibited word: 'cat'.",
        ], $rule->validate($document));
    }
}
