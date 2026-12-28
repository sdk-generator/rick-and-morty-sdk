<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql\Post\Response200\Data;

use \RickAndMortySDK\Collections\Graphql\Post\Response200\Data\Characters\Results;
use \RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters\Info;
use \SDKRuntime\Models\DTO;

final class Characters extends DTO
{
    public Info $info;

    public Results $results;
}
