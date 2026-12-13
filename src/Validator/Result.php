<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator;

use Avpav\DocumentValidator\Validator\Constraint\ConstraintViolation;

final class Result
{
    public bool $isValid {
        get => count($this->errors) === 0;
    }

    /**
     * @var ConstraintViolation[]
     */
    public private(set) array $errors = [];

    public function addError(ConstraintViolation $error): self
    {
        $this->errors[] = $error;

        return $this;
    }
}
