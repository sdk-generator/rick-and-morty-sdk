<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \RickAndMortySDK\Collections\GraphQlResponse200DataCharactersResults;
use \SDKRuntime\Models\DTO;

final class GraphQlResponse200DataCharacters extends DTO
{
    public GraphQlResponse200DataCharactersInfo $info;

    public GraphQlResponse200DataCharactersResults $results;
}
