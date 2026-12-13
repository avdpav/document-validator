<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;
use Avpav\DocumentValidator\Validator\ValidatorInterface;

interface ConstraintInterface
{
    public function getValidator(): ValidatorInterface;
}
