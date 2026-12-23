<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters\Results;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $name;
}
