<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Document\Validator;

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Tenant\TenantRepositoryInterface;
use Avpav\DocumentValidator\Validator\Result;

final class DocumentValidator
{
    public function __construct(
        private TenantRepositoryInterface $tenantRepository,
        private DocumentPropertyAccessor $propertyAccessor,
    ) {}

    public function validate(Document $doc): Result
    {
        if (null === $tenant = $this->tenantRepository->find($doc->tenantId)) {
            throw new TenantNotFoundException(\sprintf('Tenant with id \'%s\' not found', $doc->tenantId));
        }

        if (null === $constraint = $tenant->documentConstraint) {
            return new Result();
        }

        return $constraint
            ->setPropertyAccessor($this->propertyAccessor)
            ->getValidator()
            ->validate($doc);
    }
}
