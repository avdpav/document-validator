<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;

use Avpav\DocumentValidator\Validator\ValidatorInterface;
use Avpav\DocumentValidator\Validator\Result;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;

class Length implements ConstraintInterface, ValidatorInterface
{
    private const VALUE_TOO_SHORT = 'Text should not be shorter than %d';
    private const VALUE_TOO_LONG = 'Text should not be longer than %d';

    public function __construct(
        public readonly ?int $min = null,
        public readonly ?int $max = null,
        public string $minMessage = self::VALUE_TOO_SHORT,
        public string $maxMessage = self::VALUE_TOO_LONG,
    ) {
        if ($this->min === null && $this->max === null) {
            throw new \LogicException('At least one of `min` or `max` properties should be configured');
        }
    }

    public function getValidator(): ValidatorInterface
    {
        return $this;
    }

    public function validate(mixed $value): Result
    {
        if (!$this->supports($value)) {
            throw new UnsupportedValueException($value, 'string');
        }

        $res = new Result();
        if (null !== $this->min && null !== $minViolation = $this->validateMin($value)) {
            $res->addError($minViolation);
        }
        if (null !== $this->max && null !== $maxViolation = $this->validateMax($value)) {
            $res->addError($maxViolation);
        }

        return $res;
    }

    public function supports(mixed $value): bool
    {
        return \is_string($value);
    }

    private function validateMin(string $value): ?ConstraintViolation
    {
        if (strlen($value) >= $this->min) {
            return null;
        }

        return new ConstraintViolation(\sprintf($this->minMessage, $this->min));
    }

    private function validateMax(string $value): ?ConstraintViolation
    {
        if (strlen($value) <= $this->max) {
            return null;
        }

        return new ConstraintViolation(\sprintf($this->maxMessage, $this->max));
    }
}
