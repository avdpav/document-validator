<?php

declare(strict_types=1);

namespace Avpav\DocumentValidator\Document;

final class Document
{
    /**
     * @param array<string,string> $metadata
     */
    public function __construct(
        public private(set) string $id,
        public private(set) string $tenantId,
        public private(set) string $content,
        public private(set) array $metadata,
    ) {}

    public function updateContent(string $content): void
    {
        $this->content = $content;
    }

    public function addMetadataKey(string $key, string $value): void
    {
        $this->metadata[$key] = $value;
    }
}
