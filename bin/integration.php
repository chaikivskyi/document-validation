<?php

use App\Application\Document\CreateDocument\CreateDocumentCommand;
use App\Application\Document\CreateDocument\CreateDocumentHandler;
use App\Application\Document\ValidateDocument\ValidateDocumentCommand;
use App\Application\Document\ValidateDocument\ValidateDocumentHandler;
use App\Application\Tenant\ConfigureValidationRules\ConfigureValidationRulesCommand;
use App\Application\Tenant\ConfigureValidationRules\ConfigureValidationRulesHandler;
use App\Application\Tenant\CreateTenant\CreateTenantHandler;
use App\Domain\Document\Validation\Rules\MaxSizeRule;
use App\Domain\Document\Validation\Rules\ProhibitedWordsRule;
use App\Domain\Document\Validation\Rules\RequiredMetadataRule;
use App\Domain\Document\Validation\ValidationResult;
use App\Infrastructure\Container\ContainerFactory;

require_once __DIR__ . '/../vendor/autoload.php';

$container = ContainerFactory::create();

$createTenant = $container->get(CreateTenantHandler::class);
$createDocument = $container->get(CreateDocumentHandler::class);
$configureValidationRules = $container->get(ConfigureValidationRulesHandler::class);
$validateDocument = $container->get(ValidateDocumentHandler::class);

$printResult = static function (string $label, ValidationResult $result): void {
    echo $label . ':' . PHP_EOL;

    if ($result->isValid()) {
        echo 'Document is valid' . PHP_EOL;

        return;
    }

    foreach ($result->getErrors() as $error) {
        echo $error . PHP_EOL;
    }
};

try {
    $tenantId = $createTenant->handle();

    $configureValidationRules->handle(
        new ConfigureValidationRulesCommand($tenantId, [new MaxSizeRule(10), new ProhibitedWordsRule(['test']), new RequiredMetadataRule(['title'])])
    );

    $invalidDocumentId = $createDocument->handle(
        new CreateDocumentCommand($tenantId, 'content content content', ['test' => 'test'])
    );

    $validDocumentId = $createDocument->handle(
        new CreateDocumentCommand($tenantId, 'Hello', ['title' => 'Greeting'])
    );

    $printResult(sprintf('Invalid document %s', $invalidDocumentId), $validateDocument->handle(new ValidateDocumentCommand($invalidDocumentId)));
    $printResult(sprintf('Valid document %s', $validDocumentId), $validateDocument->handle(new ValidateDocumentCommand($validDocumentId)));
} catch (Throwable $e) {
    echo $e->getMessage().PHP_EOL;
    exit(1);
}
