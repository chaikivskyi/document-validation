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
use App\Infrastructure\Container\ContainerFactory;

require_once __DIR__ . '/../vendor/autoload.php';

$container = ContainerFactory::create();

$createTenant = $container->get(CreateTenantHandler::class);
$createDocument = $container->get(CreateDocumentHandler::class);
$configureValidationRules = $container->get(ConfigureValidationRulesHandler::class);
$validateDocument = $container->get(ValidateDocumentHandler::class);

try {
    $tenantId = $createTenant->handle();
    $documentId = $createDocument->handle(
        new CreateDocumentCommand($tenantId, 'content content content', ['test' => 'test'])
    );

    $configureValidationRules->handle(
        new ConfigureValidationRulesCommand($tenantId, [new MaxSizeRule(10), new ProhibitedWordsRule(['test']), new RequiredMetadataRule(['title'])])
    );

    $validationResult = $validateDocument->handle(new ValidateDocumentCommand($documentId));

    if ($validationResult->isValid()) {
        echo 'Document is valid';
    } else {
        foreach ($validationResult->getErrors() as $error) {
            echo $error.PHP_EOL;
        }
    }
} catch (Throwable $e) {
    echo $e->getMessage().PHP_EOL;
}
