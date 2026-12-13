<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Validator\Constraint;

final class ConstraintViolation
{
    public function __construct(
        public private(set) string $message,
        public private(set) ?string $path = null,
    ) {}

    public function prependPath(string $path): self
    {
        $newPath = \rtrim(\sprintf('%s.%s', $path, $this->path), '.');

        return new static($this->message, $newPath);
    }
}
