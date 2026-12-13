<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator;

final class UnsupportedValueException extends \RuntimeException
{
    public function __construct(mixed $value, string $expectedType)
    {
        parent::__construct(\sprintf(
            'Expected value of type %s, got %s',
            $expectedType,
            \is_object($value) ? \get_class($value) : \gettype($value)
        ));
    }
}
