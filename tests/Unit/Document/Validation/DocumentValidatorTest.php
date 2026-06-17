<?php

namespace Tests\Unit\Document\Validation;

use App\Domain\Document\Document;
use App\Domain\Document\Validation\DocumentValidationRuleInterface;
use App\Domain\Document\Validation\DocumentValidator;
use App\Domain\Document\Validation\TenantValidationRules;
use App\Domain\Tenant\TenantId;
use App\Infrastructure\Repository\InMemoryTenantValidationRuleRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Fixture\DocumentBuilder;

class DocumentValidatorTest extends TestCase
{
    private const TENANT_ID = '11111111-1111-1111-1111-111111111111';
    private const OTHER_TENANT_ID = '99999999-9999-9999-9999-999999999999';

    #[DataProvider('validRuleSetProvider')]
    public function test_document_is_valid(array $rules): void
    {
        $validator = $this->validatorWithRules(...$rules);

        $result = $validator->validate($this->document());

        $this->assertTrue($result->isValid());
        $this->assertSame([], $result->getErrors());
    }

    public static function validRuleSetProvider(): array
    {
        return [
            'tenant has no rules' => [[]],
            'all rules pass' => [[self::passingRule(), self::passingRule()]],
        ];
    }

    #[DataProvider('invalidRuleSetProvider')]
    public function test_document_is_invalid_and_collects_errors(array $rules, array $expectedErrors): void
    {
        $validator = $this->validatorWithRules(...$rules);

        $result = $validator->validate($this->document());

        $this->assertFalse($result->isValid());
        $this->assertSame($expectedErrors, $result->getErrors());
    }

    public static function invalidRuleSetProvider(): array
    {
        return [
            'a single failing rule' => [
                [self::failingRule('document is too large')],
                ['document is too large'],
            ],
            'errors from multiple failing rules are aggregated in order' => [
                [self::failingRule('first error'), self::passingRule(), self::failingRule('second error')],
                ['first error', 'second error'],
            ],
            'a single rule can contribute multiple errors' => [
                [self::failingRule('missing title', 'missing author')],
                ['missing title', 'missing author'],
            ],
        ];
    }

    public function test_only_rules_for_the_documents_tenant_are_applied(): void
    {
        $repository = new InMemoryTenantValidationRuleRepository();
        $repository->save(new TenantValidationRules(new TenantId(self::TENANT_ID), [self::failingRule('rule for our tenant')]));
        $repository->save(new TenantValidationRules(new TenantId(self::OTHER_TENANT_ID), [self::failingRule('rule for another tenant')]));

        $result = (new DocumentValidator($repository))->validate($this->document());

        $this->assertSame(['rule for our tenant'], $result->getErrors());
    }

    private function validatorWithRules(DocumentValidationRuleInterface ...$rules): DocumentValidator
    {
        $repository = new InMemoryTenantValidationRuleRepository();
        $repository->save(new TenantValidationRules(new TenantId(self::TENANT_ID), $rules));

        return new DocumentValidator($repository);
    }

    private function document(): Document
    {
        return DocumentBuilder::aDocument()->forTenant(self::TENANT_ID)->build();
    }

    private static function passingRule(): DocumentValidationRuleInterface
    {
        return new class implements DocumentValidationRuleInterface {
            public function validate(Document $document): array
            {
                return [];
            }
        };
    }

    private static function failingRule(string ...$errors): DocumentValidationRuleInterface
    {
        return new class(array_values($errors)) implements DocumentValidationRuleInterface {
            /**
             * @param list<string> $errors
             */
            public function __construct(private readonly array $errors) {}

            public function validate(Document $document): array
            {
                return $this->errors;
            }
        };
    }
}
