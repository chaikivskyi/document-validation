<?php

namespace Tests\Unit\Document\Validation;

use App\Domain\Document\Validation\ValidationResult;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ValidationResultTest extends TestCase
{
    public function test_a_successful_result_is_valid_and_has_no_errors(): void
    {
        $result = ValidationResult::success();

        $this->assertTrue($result->isValid());
        $this->assertSame([], $result->getErrors());
    }

    public function test_a_result_with_errors_is_invalid_and_exposes_the_errors(): void
    {
        $result = ValidationResult::withErrors(['too large', 'missing title']);

        $this->assertFalse($result->isValid());
        $this->assertSame(['too large', 'missing title'], $result->getErrors());
    }

    public function test_a_failed_result_must_contain_at_least_one_error(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ValidationResult::withErrors([]);
    }
}
