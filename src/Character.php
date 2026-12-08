<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class Character extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** GET /character [operationId: getAllCharacters] */
    /**
     * Get all characters
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public static function get(?\RickAndMortySDK\Params\Query\Character\Get $query = null): \RickAndMortySDK\Responses\Character\Get
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Character::class)->get($query);
    }

    /** GET /character/{id} [operationId: getASingleCharacter] */
    /**
     * Get a single character
     *
     * [Character](https://rickandmortyapi.com/documentation/#character): used to get all the characters.
     */
    public static function getById(\RickAndMortySDK\PathParams\Character\ById $identifier, ?\RickAndMortySDK\Params\Query\Character\ById\Get $query = null): \RickAndMortySDK\DTOs\OneOfCharacterOrList
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Character::class)->getById($identifier, $query);
    }
}
