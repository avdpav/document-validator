<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator;

interface ValidatorInterface
{
    public function validate(mixed $value): Result;

    public function supports(mixed $value): bool;
}
