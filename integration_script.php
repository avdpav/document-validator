#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Avpav\DocumentValidator\Document\Document;
use Avpav\DocumentValidator\Document\Validator\DocumentPropertyAccessor;
use Avpav\DocumentValidator\Document\Validator\DocumentValidator;
use Avpav\DocumentValidator\Tenant\StubTenantRepository;
use Avpav\DocumentValidator\Tenant\Tenant;
use Avpav\DocumentValidator\Validator\Constraint\ArrayContainsKey;
use Avpav\DocumentValidator\Validator\Constraint\ForbiddenWords;
use Avpav\DocumentValidator\Validator\Constraint\Length;
use Avpav\DocumentValidator\Validator\Constraint\ObjectConstraint;

$tenantRepository = new StubTenantRepository([
    'with_custom_message' => new Tenant('with_custom_message', new ObjectConstraint([
        'content' => [
            new Length(max: 100, maxMessage: 'Document content mustn\'t exceeed %d bytes'),
            new ForbiddenWords(['Sony', 'PlayStation'], caseSensitive: true),
        ],
        'metadata' => [new ArrayContainsKey('author', 'Metadata must contain \'%s\'')],
    ])),
]);

$documentDataset = [
    ['80537097-f464-4357-85d0-4b0b707c4741', StubTenantRepository::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS, 'Test', []],
    ['a8839ae5-9a3a-4574-96d8-1034c7c8c4af', StubTenantRepository::TENANT_WITH_FORBIDDEN_WORDS_AND_REQUIRED_KEYS, 'Test', ['author' => 'avpav', 'created_at' => '2026-12-13T20:05:55']],
    ['ce0a44de-2717-4ec8-a445-c228f971095a', 'with_custom_message', <<<EOF
        Rugrats: Search for Reptar is a platform video game developed by n-Space and published by THQ.
        It was released in late 1998 for the Sony PlayStation. Based on the television show Rugrats, the game follows
        the show's main character, Tommy Pickles, who must find lost pieces of
        his Reptar puzzle in fourteen stages based on episodes from the television show,
        as well as minigames. The game was designed to appeal to children;
        Sony Computer Entertainment America and THQ jointly sponsored a marketing campaign
        for the North American release, the second-biggest for a video game in 1998.
        Reviews of the game were mixed, praising the graphics and entertainment value
        for children but criticizing the camera and control mechanics.
        It was the third-best-selling game in the first two weeks of its release and sold nearly 1.5 million copies.
        It was re-released under Sony's Greatest Hits brand in 1999 and in
        2026 as part of the Rugrats: Retro Rewind Collection compilation.
    EOF, []],
];

$validator = new DocumentValidator($tenantRepository, new DocumentPropertyAccessor());
foreach ($documentDataset as $docData) {
    $doc = new Document(...$docData);
    $result = $validator->validate($doc);
    \printf(
        "\n-------\nDocument:\n%s\n\n\nValidation:\n%s\n-------\n",
        \json_encode($doc, JSON_PRETTY_PRINT),
        \json_encode($result, JSON_PRETTY_PRINT),
    );
}
