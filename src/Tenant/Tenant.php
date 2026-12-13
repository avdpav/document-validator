<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Tenant;

use Avpav\DocumentValidator\Validator\Constraint\ObjectConstraint;

final class Tenant
{
    public function __construct(
        public readonly string $id,
        public ?ObjectConstraint $documentConstraint = null,
    ) {}
}
