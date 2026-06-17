# Document Validation Component

A small validation component for a multi-tenant document processing platform. Each tenant
configures the rules its uploaded documents must satisfy, and a document is validated against
the rules belonging to its tenant.

## Design reasoning

The code is split into three layers: **Domain** (entities, value objects, validation rules,
repository interfaces), **Application** (a command/handler per use case), and **Infrastructure**
(repositories implementation and a small DI container). Dependencies point inwards, so the validation
logic has no framework or storage concerns and is easy to test.

To keep the system *extensible without changing core logic*, every rule implements interface
(`DocumentValidationRuleInterface`), and `DocumentValidator` just runs the rules configured for a
document's tenant and collects their messages. Adding a rule means adding a class — nothing else
changes. A tenant with no rules simply passes.

Validation returns an immutable `ValidationResult` (`isValid()` plus a list of error messages)
instead of throwing, since a failing document is an expected outcome. Real errors are handled
separately: value objects reject invalid input on construction, and missing tenants or documents
raise explicit `NotFoundException`s.

## Project layout

```
src/
  Domain/          Entities, value objects, validation rules, repository interfaces
  Application/     One command + handler per use case
  Infrastructure/  In-memory repositories and the DI container
bin/integration.php  End-to-end demonstration script
tests/               Unit and functional tests
```

## Running

```bash
composer install

# End-to-end demonstration (shows both a passing and a failing document)
php bin/integration.php

# Test suite
vendor/bin/phpunit
```

## Requirements

- PHP 8.5+
- Composer
