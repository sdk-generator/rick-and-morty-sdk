<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class Episode extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** GET /episode [operationId: getAllEpisodes] */
    /**
     * Get all episodes
     */
    public static function get(?\RickAndMortySDK\Params\Query\Episode\Get $query = null): \RickAndMortySDK\Responses\Episode\Get
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Episode::class)->get($query);
    }

    /** GET /episode/{episodeId} [operationId: getASingleEpisode] */
    /**
     * Get a single episode
     */
    public static function getByEpisodeId(\RickAndMortySDK\PathParams\Episode\ByEpisodeId $identifier): \RickAndMortySDK\DTOs\OneOfEpisodeOrList
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Episode::class)->getByEpisodeId($identifier);
    }
}
