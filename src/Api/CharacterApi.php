<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\CharacterArray;
use \RickAndMortySDK\DTOs\Character;
use \RickAndMortySDK\DTOs\Character\Get\Response200;
use \RickAndMortySDK\Path\Character\ById;
use \RickAndMortySDK\Query\Character\Get;
use \RickAndMortySDK\Query\Character\ById\Get as ByIdGet;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CharacterApi extends RickAndMortySDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/character',
            query: $query,
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): Character|CharacterArray {
        /** @var Character|CharacterArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/character/{id}',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ['object' => Character::class, 'array' => CharacterArray::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
