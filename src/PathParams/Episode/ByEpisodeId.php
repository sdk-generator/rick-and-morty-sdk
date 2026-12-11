<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Episode;

final class ByEpisodeId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'episodeId',
    ];

    protected const array VALIDATION = [
        'episodeId' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $episodeId;

    /**
     * @param list<int> $episodeId
     */
    public function __construct(array $episodeId)
    {
        $this->episodeId = $episodeId;
        $this->validateLevel('request');
    }
}
