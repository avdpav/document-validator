<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator\Constraints;

use Avpav\DocumentValidator\Validator\Constraint\Length;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class LengthTest extends TestCase
{
    #[Test]
    public function noViolationOnValidString(): void
    {
        $value = 'Some valid string';

        $constraint = new Length(min: 0, max: 100);
        $result = $constraint->validate($value);

        $this->assertTrue($result->isValid);
    }

    #[Test]
    public function correctlyValidatesMinViolation(): void
    {
        $value = 'too short';
        $minMessage = 'TOO_SHORT';

        $constraint = new Length(min: 100, minMessage: $minMessage);
        $result = $constraint->validate($value);

        $this->assertFalse($result->isValid);
        $this->assertCount(1, $result->errors);
        $this->assertEquals($minMessage, $result->errors[0]->message);
    }

    #[Test]
    public function correctlyValidatesMaxViolation(): void
    {
        $value = 'too long';
        $maxMessage = 'TOO_LONG';

        $constraint = new Length(max: 5, maxMessage: $maxMessage);
        $result = $constraint->validate($value);

        $this->assertFalse($result->isValid);
        $this->assertCount(1, $result->errors);
        $this->assertEquals($maxMessage, $result->errors[0]->message);
    }

    #[Test]
    public function exceptionIfNeitherMinNorMaxProvided(): void
    {
        $this->expectException(\LogicException::class);
        new Length();
    }

    #[Test]
    public function onlySupportsString(): void
    {
        $constraint = new Length(max: 10);

        $this->assertTrue($constraint->supports('string'));
        $this->assertFalse($constraint->supports(1));
        $this->assertFalse($constraint->supports(new \DateTime()));
    }

    #[Test]
    #[DataProvider('unsupportedValuesDataProvider')]
    public function throwsWhenValueNotSupported(mixed $value): void
    {
        $this->expectException(UnsupportedValueException::class);
        (new Length(max: 10))->validate($value);
    }

    public static function unsupportedValuesDataProvider(): \Generator
    {
        yield [1];
        yield [new \DateTime()];
    }
}
