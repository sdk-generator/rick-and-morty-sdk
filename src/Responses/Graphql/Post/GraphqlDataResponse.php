<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses\Graphql\Post;

final class GraphqlDataResponse extends \SDKGenerator\Runtime\DTO
{
    public \RickAndMortySDK\Responses\Graphql\Post\Data\DataCharactersResponse $characters;
    public \RickAndMortySDK\Collections\Location2Array $episodesByIds;
    public \RickAndMortySDK\DTOs\Location2 $location;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'episodesByIds' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->episodesByIds = new \RickAndMortySDK\Collections\Location2Array(\SDKGenerator\Runtime\Hydrator::models($value, \RickAndMortySDK\DTOs\Location2::class)) : parent::assignMember($name, $value),
            'location' => $value instanceof \stdClass ? $this->location = new \RickAndMortySDK\DTOs\Location2($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
