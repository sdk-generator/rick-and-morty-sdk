<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \SDKRuntime\Models\DTO;

final class ResourcesResponse200 extends DTO
{
    public string $characters;

    public string $episodes;

    public string $locations;
}
