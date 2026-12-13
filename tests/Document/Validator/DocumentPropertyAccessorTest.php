<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Document\Validator;

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Document\Validator\DocumentPropertyAccessor;
use Avpav\DocumentValidator\Validator\UnknownPropertyException;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DocumentPropertyAccessorTest extends TestCase
{
    #[Test]
    public function throwsIfNotDocument(): void
    {
        $this->expectException(UnsupportedValueException::class);
        new DocumentPropertyAccessor()->getValue(new \stdClass, 'test');
    }

    #[Test]
    public function throwsIfUnknownProperty(): void
    {
        $this->expectException(UnknownPropertyException::class);
        new DocumentPropertyAccessor()->getValue($this->getDocument(), 'test');
    }

    #[Test]
    public function correctlyExtractsValues(): void
    {
        $document = $this->getDocument();
        $accessor = new DocumentPropertyAccessor();

        $this->assertEquals($document->id, $accessor->getValue($document, 'id'));
        $this->assertEquals($document->tenantId, $accessor->getValue($document, 'tenantId'));
        $this->assertEquals($document->content, $accessor->getValue($document, 'content'));
        $this->assertEquals($document->metadata, $accessor->getValue($document, 'metadata'));
    }

    private function getDocument(): Document
    {
        return new Document('id', 'tenantId', 'content', []);
    }
}
