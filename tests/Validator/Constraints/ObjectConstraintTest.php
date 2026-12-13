<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator\Constraints;

use Avpav\DocumentValidator\Validator\Constraint\ArrayContainsKey;
use Avpav\DocumentValidator\Validator\Constraint\Length;
use Avpav\DocumentValidator\Validator\Constraint\ObjectConstraint;
use Avpav\DocumentValidator\Validator\PropertyAccessorInterface;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

class ObjectConstraintTest extends TestCase
{
    #[Test]
    public function throwsWhenNoPropertyAccessorIsConfigured(): void
    {
        $this->expectException(\RuntimeException::class);
        new ObjectConstraint()->validate(new \stdClass());
    }

    #[Test]
    public function onlySupportsObjects(): void
    {
        $constraint = new ObjectConstraint();
        $this->assertTrue($constraint->supports(new \stdClass()));
        $this->assertTrue($constraint->supports(new \DateTime()));
        $this->assertFalse($constraint->supports(['test']));
        $this->assertFalse($constraint->supports('test'));
        $this->assertFalse($constraint->supports(1));
    }

    #[Test]
    public function validatesObjectProperties(): void
    {
        $constraint = new ObjectConstraint([
            'short_string' => [new Length(min: 100)],
            'missing_key' => [new ArrayContainsKey('test'), new ArrayContainsKey('test2')],
        ]);
        $obj = new \stdClass();
        $constraint->setPropertyAccessor($this->getPropertyAccessorProvider($obj));

        $result = $constraint->validate($obj);

        $this->assertCount(3, $result->errors);
    }

    #[Test]
    public function setsPropertyPathOnViolation(): void
    {
        $constraint = new ObjectConstraint([
            'short_string' => [new Length(min: 100)],
        ]);
        $obj = new \stdClass();
        $constraint->setPropertyAccessor($this->getPropertyAccessorProvider($obj));

        $result = $constraint->validate($obj);

        $this->assertEquals('short_string', $result->errors[0]->path);
    }

    private function getPropertyAccessorProvider(object $obj): PropertyAccessorInterface&Stub
    {
        $mock = $this->createStub(PropertyAccessorInterface::class);
        $mock->method('getValue')->willReturnMap([
            [$obj, 'short_string', 'test'],
            [$obj, 'missing_key', []],
        ]);

        return $mock;
    }
}
