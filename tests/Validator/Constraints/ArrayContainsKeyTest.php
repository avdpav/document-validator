<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator\Constraints;

use Avpav\DocumentValidator\Validator\Constraint\ArrayContainsKey;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ArrayContainsKeyTest extends TestCase
{
    #[Test]
    public function noViolationWhenKeyExists(): void
    {
        $value = ['test' => 1234, 'other_key' => 1];
        $constraint = new ArrayContainsKey('test');

        $this->assertTrue($constraint->validate($value)->isValid);
    }

    #[Test]
    public function violationWhenKeyIsMissing(): void
    {
        $value = ['other_key' => 1];
        $constraint = new ArrayContainsKey('test');

        $result = $constraint->validate($value);

        $this->assertCount(1, $result->errors);
        $this->assertFalse($result->isValid);
    }

    #[Test]
    public function onlySupportsArray(): void
    {
        $constraint = new ArrayContainsKey('test');

        $this->assertTrue($constraint->supports([]));
        $this->assertFalse($constraint->supports(''));
        $this->assertFalse($constraint->supports(1));
        $this->assertFalse($constraint->supports(new \DateTime()));
    }


    #[Test]
    #[DataProvider('unsupportedValuesDataProvider')]
    public function throwsWhenValueNotSupported(mixed $value): void
    {
        $this->expectException(UnsupportedValueException::class);
        (new ArrayContainsKey('test'))->validate($value);
    }

    public static function unsupportedValuesDataProvider(): \Generator
    {
        yield [1];
        yield [new \DateTime()];
        yield ['test'];
    }
}
