<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class Location extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** GET /location [operationId: getAllLocations] */
    /**
     * Get all locations
     */
    public static function get(?\RickAndMortySDK\Params\Query\Location\Get $query = null): \RickAndMortySDK\Responses\Location\Get
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Location::class)->get($query);
    }

    /** GET /location/{locationId} [operationId: getSingleLocation] */
    /**
     * Get single location
     */
    public static function getByLocationId(\RickAndMortySDK\PathParams\Location\ByLocationId $identifier): \RickAndMortySDK\DTOs\OneOfLocationOrList
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Location::class)->getByLocationId($identifier);
    }
}
