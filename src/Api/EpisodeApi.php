<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\EpisodeArray;
use \RickAndMortySDK\DTOs\Episode;
use \RickAndMortySDK\DTOs\Episode\Get\Response200;
use \RickAndMortySDK\Path\Episode\ByEpisodeId;
use \RickAndMortySDK\Query\Episode\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class EpisodeApi extends RickAndMortySDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/episode',
            query: $query,
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByEpisodeId(
        ByEpisodeId $path,
        ?Connector $connector = null,
    ): Episode|EpisodeArray {
        /** @var Episode|EpisodeArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/episode/{episodeId}',
            path: $path,
            auth: [],
            responses: [200 => ['object' => Episode::class, 'array' => EpisodeArray::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
