<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator;

use Avpav\DocumentValidator\Validator\Constraint\ConstraintViolation;
use Avpav\DocumentValidator\Validator\Result;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ResultTest extends TestCase
{
    #[Test]
    public function isValidWhenNoErrors(): void
    {
        $this->assertTrue(new Result()->isValid);
    }

    #[Test]
    public function notValidWhenAtLeastOneError(): void
    {
        $this->assertFalse(
            new Result()
                ->addError(new ConstraintViolation('test'))
                ->isValid
        );
    }
}
