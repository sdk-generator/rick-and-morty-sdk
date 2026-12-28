<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters;

use \SDKRuntime\Models\DTO;

final class Info extends DTO
{
    public int $count;
}
