#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Document\Validator\DocumentPropertyAccessor;
use Avpav\DocumentValidator\Document\Validator\DocumentValidator;
use Avpav\DocumentValidator\Tenant\StubTenantRepository;

$tenantRepository = new StubTenantRepository();

$document = new Document(
    'id',
    StubTenantRepository::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS,
    'Test',
    []
);

$validator = new DocumentValidator($tenantRepository, new DocumentPropertyAccessor());

$result = $validator->validate($document);

echo \json_encode($result, \JSON_PRETTY_PRINT) . "\n";
