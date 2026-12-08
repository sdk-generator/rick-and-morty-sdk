<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class Episode extends \RickAndMortySDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/episode',
        'responseType' => '\\RickAndMortySDK\\Responses\\Episode\\Get',
    ];

    /**
     * Get all episodes
     */
    public function get(?\RickAndMortySDK\Params\Query\Episode\Get $query = null): \RickAndMortySDK\Responses\Episode\Get
    {
        /** @var \RickAndMortySDK\Responses\Episode\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_EPISODE_ID = [
        'method' => 'GET',
        'path' => '/episode/{episodeId}',
        'responseType' => '\\RickAndMortySDK\\DTOs\\OneOfEpisodeOrList',
        'validation' => [
            'episodeId' => [
                'items' => [
                    'type' => 'int',
                    'rules' => [],
                ],
            ],
        ],
        'pathSerialization' => [
            'episodeId' => 'csv',
        ],
    ];

    /**
     * Get a single episode
     */
    public function getByEpisodeId(\RickAndMortySDK\PathParams\Episode\ByEpisodeId $identifier): \RickAndMortySDK\DTOs\OneOfEpisodeOrList
    {
        /** @var \RickAndMortySDK\DTOs\OneOfEpisodeOrList $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_EPISODE_ID), path: $identifier);
        return $result;
    }
}
