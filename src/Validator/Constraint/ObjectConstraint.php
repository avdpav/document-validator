<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;

use Avpav\DocumentValidator\Validator\PropertyAccessorInterface;
use Avpav\DocumentValidator\Validator\ValidatorInterface;
use Avpav\DocumentValidator\Validator\Result;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use Override;

class ObjectConstraint implements ConstraintInterface, ValidatorInterface
{
    /**
     * @param array<string, ConstraintInterface[]> $propertyConstraints
     */
    public function __construct(
        public private(set) array $propertyConstraints = [],
        private ?PropertyAccessorInterface $propertyAccessor = null,
    ) {}

    public function setPropertyAccessor(PropertyAccessorInterface $propertyAccessor): self
    {
        $this->propertyAccessor = $propertyAccessor;

        return $this;
    }

    public function addPropertyConstraint(string $property, ConstraintInterface $constraint): self
    {
        $this->propertyConstraints[$property][] = $constraint;

        return $this;
    }

    #[Override]
    public function getValidator(): ValidatorInterface
    {
        return $this;
    }

    #[Override]
    public function validate(mixed $value): Result
    {
        if (!$this->supports($value)) {
            throw new UnsupportedValueException($value, 'object');
        }

        if (null === $this->propertyAccessor) {
            throw new \RuntimeException('Property accessor is not configured');
        }

        $result = new Result();

        foreach ($this->propertyConstraints as $property => $constraints) {
            foreach ($constraints as $propConstraint) {
                $validator = $propConstraint->getValidator();
                $propVal = $this->propertyAccessor->getValue($value, $property);

                foreach ($validator->validate($propVal)->errors as $violation) {
                    $result->addError($violation->prependPath($property));
                }
            }
        }

        return $result;
    }

    #[Override]
    public function supports(mixed $value): bool
    {
        return \is_object($value);
    }
}
