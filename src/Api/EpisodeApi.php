<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\GetASingleEpisodeResponse200List;
use \RickAndMortySDK\DTO\{Episode, GetAllEpisodesResponse200};
use \RickAndMortySDK\Path\EpisodeIdPath;
use \RickAndMortySDK\Query\GetAllEpisodesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EpisodeApi extends RickAndMortySDK
{
    public static function get(
        ?GetAllEpisodesQuery $query = null,
        ?Connector $connector = null,
    ): GetAllEpisodesResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/episode',
            query: $query,
            auth: [],
            responses: [200 => GetAllEpisodesResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByEpisodeId(
        EpisodeIdPath $path,
        ?Connector $connector = null,
    ): Episode|GetASingleEpisodeResponse200List {
        /** @var Episode|GetASingleEpisodeResponse200List $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/episode/{episodeId}',
            path: $path,
            auth: [],
            responses: [200 => ['object' => Episode::class, 'array' => GetASingleEpisodeResponse200List::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
