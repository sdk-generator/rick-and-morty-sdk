<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses\Graphql\Post\Data;

final class DataCharactersResponse extends \SDKGenerator\Runtime\DTO
{
    public \RickAndMortySDK\Responses\Graphql\Post\Data\Characters\CharactersInfoResponse $info;
    public \RickAndMortySDK\Collections\Responses\Graphql\Post\Data\Characters\CharactersResultsResponseArray $results;
}
