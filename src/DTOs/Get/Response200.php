<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Get;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $characters;

    public string $episodes;

    public string $locations;
}
