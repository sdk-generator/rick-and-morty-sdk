<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\LocationArray;
use \RickAndMortySDK\DTOs\Location;
use \RickAndMortySDK\DTOs\Location\Get\Response200;
use \RickAndMortySDK\Path\Location\ByLocationId;
use \RickAndMortySDK\Query\Location\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LocationApi extends RickAndMortySDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/location',
            query: $query,
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByLocationId(
        ByLocationId $path,
        ?Connector $connector = null,
    ): Location|LocationArray {
        /** @var Location|LocationArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/location/{locationId}',
            path: $path,
            auth: [],
            responses: [200 => ['object' => Location::class, 'array' => LocationArray::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
