<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\GetSingleLocationResponse200List;
use \RickAndMortySDK\DTO\{GetAllLocationsResponse200, Location};
use \RickAndMortySDK\Path\LocationIdPath;
use \RickAndMortySDK\Query\GetAllLocationsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LocationApi extends RickAndMortySDK
{
    public static function get(
        ?GetAllLocationsQuery $query = null,
        ?Connector $connector = null,
    ): GetAllLocationsResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/location',
            query: $query,
            auth: [],
            responses: [200 => GetAllLocationsResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getByLocationId(
        LocationIdPath $path,
        ?Connector $connector = null,
    ): Location|GetSingleLocationResponse200List {
        /** @var Location|GetSingleLocationResponse200List $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/location/{locationId}',
            path: $path,
            auth: [],
            responses: [200 => ['object' => Location::class, 'array' => GetSingleLocationResponse200List::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
