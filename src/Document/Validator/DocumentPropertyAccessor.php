<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Document\Validator;

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Validator\PropertyAccessorInterface;
use Avpav\DocumentValidator\Validator\UnknownPropertyException;
use Avpav\DocumentValidator\Validator\UnsupportedValueException;
use Override;

final class DocumentPropertyAccessor implements PropertyAccessorInterface
{
    #[Override]
    public function getValue(object $obj, string $property): mixed
    {
        if (!$obj instanceof Document) {
            throw new UnsupportedValueException($obj, Document::class);
        }

        return match ($property) {
            'id' => $obj->id,
            'tenantId' => $obj->tenantId,
            'content' => $obj->content,
            'metadata' => $obj->metadata,
            default => throw new UnknownPropertyException(Document::class, $property),
        };
    }
}
