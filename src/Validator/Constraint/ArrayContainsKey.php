<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;

use Avpav\DocumentValidator\Validator\Result;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use Avpav\DocumentValidator\Validator\ValidatorInterface;
use Override;

class ArrayContainsKey implements ConstraintInterface, ValidatorInterface
{
    private const DEFAULT_MESSAGE = 'Array must contain the following key: \'%s\'';

    public function __construct(
        private string $requiredKey,
        public string $message = self::DEFAULT_MESSAGE,
    ) {}

    #[Override]
    public function getValidator(): ValidatorInterface
    {
        return $this;
    }

    #[Override]
    public function validate(mixed $value): Result
    {
        if (!$this->supports($value)) {
            throw new UnsupportedValueException($value, 'array');
        }

        $result = new Result();
        if (!\array_key_exists($this->requiredKey, $value)) {
            $result->addError(new ConstraintViolation(\sprintf($this->message, $this->requiredKey)));
        }

        return $result;
    }

    #[Override]
    public function supports(mixed $value): bool
    {
        return \is_array($value);
    }
}
