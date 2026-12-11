<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

final class OneOfEpisodeOrList extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\RickAndMortySDK\DTOs\Episode::class, \RickAndMortySDK\Collections\EpisodeArray::class];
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
