<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Document\Validator;

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Document\Validator\DocumentPropertyAccessor;
use Avpav\DocumentValidator\Document\Validator\DocumentValidator;
use Avpav\DocumentValidator\Document\Validator\TenantNotFoundException;
use Avpav\DocumentValidator\Tenant\StubTenantRepository;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DocumentValidatorTest extends TestCase
{
    #[Test]
    public function throwsWhenTenantNotFound(): void
    {
        $this->expectException(TenantNotFoundException::class);

        $validator = $this->getValidator();
        $validator->validate(new Document('id', 'not_found', '', []));
    }

    #[Test]
    public function validatesConstraints(): void
    {
        $document = new Document(
            'id',
            StubTenantRepository::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS,
            'Some random text with forbidden AI and Voldemort words',
            ['author' => 'avpav'],
        );
        $validator = $this->getValidator();

        $result = $validator->validate($document);

        $this->assertCount(3, $result->errors);
    }

    private function getValidator(): DocumentValidator
    {
        return new DocumentValidator(new StubTenantRepository(), new DocumentPropertyAccessor());
    }
}
