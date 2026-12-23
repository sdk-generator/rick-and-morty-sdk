<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \RickAndMortySDK\Collections\GraphQlResponse200DataEpisodesByIds;
use \SDKRuntime\Models\DTO;

final class GraphQlResponse200Data extends DTO
{
    public GraphQlResponse200DataCharacters $characters;

    public GraphQlResponse200DataEpisodesByIds $episodesByIds;

    public Location2 $location;
}
