<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator\Constraints;

use Avpav\DocumentValidator\Validator\Constraint\ForbiddenWords;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ForbiddenWordsTest extends TestCase
{
    #[Test]
    public function noViolationOnValidString(): void
    {
        $value = 'Some valid string';

        $constraint = new ForbiddenWords(['test']);
        $result = $constraint->validate($value);

        $this->assertTrue($result->isValid);
    }

    #[Test]
    public function correctlyValidatesMultipleForbiddenWords(): void
    {
        $value = 'Test string with multiple forbidden words';

        $constraint = new ForbiddenWords(['test', 'forbidden']);
        $result = $constraint->validate($value);

        $this->assertFalse($result->isValid);
        $this->assertCount(2, $result->errors);
    }

    #[Test]
    public function onlyExactCaseMatchesAreValidatedWhenSpecified(): void
    {
        $value = 'Test string with multiple Forbidden words';

        $constraint = new ForbiddenWords(['test', 'Forbidden'], caseSensitive: true);
        $result = $constraint->validate($value);

        $this->assertFalse($result->isValid);
        $this->assertCount(1, $result->errors);
    }

    #[Test]
    public function onlySupportsString(): void
    {
        $constraint = new ForbiddenWords(['test']);

        $this->assertTrue($constraint->supports('string'));
        $this->assertFalse($constraint->supports(1));
        $this->assertFalse($constraint->supports(new \DateTime()));
    }


    #[Test]
    #[DataProvider('unsupportedValuesDataProvider')]
    public function throwsWhenValueNotSupported(mixed $value): void
    {
        $this->expectException(UnsupportedValueException::class);
        (new ForbiddenWords(['test']))->validate($value);
    }

    public static function unsupportedValuesDataProvider(): \Generator
    {
        yield [1];
        yield [new \DateTime()];
    }
}
