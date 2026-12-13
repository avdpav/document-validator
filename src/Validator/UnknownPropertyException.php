<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator;

final class UnknownPropertyException extends \RuntimeException
{
    public function __construct(string $class, string $property)
    {
        parent::__construct(\sprintf('Property %s::%s doesn\'t exist', $class, $property));
    }
}
