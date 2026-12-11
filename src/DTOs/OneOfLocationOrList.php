<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfLocationOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Location::class, \RickAndMortySDK\Collections\LocationArray::class];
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
