<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class Location extends \RickAndMortySDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/location',
        'responseType' => '\\RickAndMortySDK\\Responses\\Location\\Get',
    ];

    /**
     * Get all locations
     */
    public function get(?\RickAndMortySDK\Params\Query\Location\Get $query = null): \RickAndMortySDK\Responses\Location\Get
    {
        /** @var \RickAndMortySDK\Responses\Location\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_LOCATION_ID = [
        'method' => 'GET',
        'path' => '/location/{locationId}',
        'responseType' => '\\RickAndMortySDK\\DTOs\\OneOfLocationOrList',
        'validation' => [
            'locationId' => [
                'items' => [
                    'type' => 'int',
                    'rules' => [],
                ],
            ],
        ],
        'pathSerialization' => [
            'locationId' => 'csv',
        ],
    ];

    /**
     * Get single location
     */
    public function getByLocationId(\RickAndMortySDK\PathParams\Location\ByLocationId $identifier): \RickAndMortySDK\DTOs\OneOfLocationOrList
    {
        /** @var \RickAndMortySDK\DTOs\OneOfLocationOrList $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_LOCATION_ID), path: $identifier);
        return $result;
    }
}
