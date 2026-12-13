<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Tenant;

interface TenantRepositoryInterface
{
    public function find(string $id): ?Tenant;
}
