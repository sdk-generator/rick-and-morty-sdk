<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfLocationOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Location::class, \RickAndMortySDK\Collections\OneOfLocationOrListVariant2Array\ListVariant2Collection::class];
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
