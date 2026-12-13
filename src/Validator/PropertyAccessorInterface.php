<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator;

interface PropertyAccessorInterface
{
    /**
     * @throws UnsupportedValueException
     * @throws UnknownPropertyException
     */
    public function getValue(object $obj, string $property): mixed;
}
