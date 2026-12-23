<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\Collections\GetASingleCharacterResponse200List;
use \RickAndMortySDK\DTO\{Character, GetAllCharactersResponse200};
use \RickAndMortySDK\Path\IdPath;
use \RickAndMortySDK\Query\{GetASingleCharacterQuery, GetAllCharactersQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CharacterApi extends RickAndMortySDK
{
    public static function get(
        ?GetAllCharactersQuery $query = null,
        ?Connector $connector = null,
    ): GetAllCharactersResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/character',
            query: $query,
            auth: [],
            responses: [200 => GetAllCharactersResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        IdPath $path,
        ?GetASingleCharacterQuery $query = null,
        ?Connector $connector = null,
    ): Character|GetASingleCharacterResponse200List {
        /** @var Character|GetASingleCharacterResponse200List $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/character/{id}',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ['object' => Character::class, 'array' => GetASingleCharacterResponse200List::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
