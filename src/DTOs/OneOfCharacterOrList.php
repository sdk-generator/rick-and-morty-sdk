<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfCharacterOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Character::class, \RickAndMortySDK\Collections\ListVariant2Collection::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
        ],
        [
            'json' => [
                'array',
            ],
        ],
    ];
}
