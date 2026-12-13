<?php

declare(strict_types=1);

namespace Tests\Avpav\DocumentValidator\Validator\Constraints;

use Avpav\DocumentValidator\Validator\Constraint\ConstraintViolation;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ConstraintViolationTest extends TestCase
{
    #[Test]
    public function messageIsSetCorrectly(): void
    {
        $msg = 'test';
        $this->assertEquals($msg, new ConstraintViolation($msg)->message);
    }

    #[Test]
    public function pathEmptyByDefault(): void
    {
        $this->assertEquals('', new ConstraintViolation('test')->path);
    }

    public function pathIsPrependedCorrectly(): void
    {
        $expectedPath = 'nested.path';
        $this->assertEquals($expectedPath, new ConstraintViolation('test', 'path')->prependPath('nested'));
    }
}
