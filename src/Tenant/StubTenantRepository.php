<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Tenant;

use Avpav\DocumentValidator\Validator\Constraint\ArrayContainsKey;
use Avpav\DocumentValidator\Validator\Constraint\ForbiddenWords;
use Avpav\DocumentValidator\Validator\Constraint\Length;
use Avpav\DocumentValidator\Validator\Constraint\ObjectConstraint;
use Override;

final class StubTenantRepository implements TenantRepositoryInterface
{
    public const TENANT_WITH_NO_CONSTRAINTS = 'no_constraints';
    public const TENANT_WITH_MAX_LENGTH_CONTRAINT = 'length';
    public const TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS = 'forbidden_words_and_required_keys';

    private array $tenants = [];

    public function __construct(array $tenants = [])
    {
        $this->tenants = [
            self::TENANT_WITH_NO_CONSTRAINTS => $this->createTenantWithNoConstraints(),
            self::TENANT_WITH_MAX_LENGTH_CONTRAINT => $this->createTenantWithLengthConstraint(),
            self::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS => $this->createTenantWithForbiddenWordsAndRequiredKeys(),
        ];
        $this->tenants = \array_merge($this->tenants, $tenants);
    }


    #[Override]
    public function find(string $id): ?Tenant
    {
        return $this->tenants[$id] ?? null;
    }

    private function createTenantWithNoConstraints(): Tenant
    {
        return new Tenant(self::TENANT_WITH_NO_CONSTRAINTS);
    }

    private function createTenantWithLengthConstraint(): Tenant
    {
        return new Tenant(
            self::TENANT_WITH_MAX_LENGTH_CONTRAINT,
            new ObjectConstraint([
                'content' => [new Length(max: 10)],
            ])
        );
    }

    private function createTenantWithForbiddenWordsAndRequiredKeys(): Tenant
    {
        return new Tenant(
            self::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS,
            new ObjectConstraint([
                'content' => [new ForbiddenWords(['AI', 'Voldemort'])],
                'metadata' => [new ArrayContainsKey('created_at'), new ArrayContainsKey('author')],
            ])
        );
    }
}
