<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql\Post\Response200;

use \RickAndMortySDK\Collections\GraphQlResponse200DataEpisodesByIds;
use \RickAndMortySDK\DTOs\Location2;
use \RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters;
use \SDKRuntime\Models\DTO;

final class Data extends DTO
{
    public Characters $characters;

    public GraphQlResponse200DataEpisodesByIds $episodesByIds;

    public Location2 $location;
}
