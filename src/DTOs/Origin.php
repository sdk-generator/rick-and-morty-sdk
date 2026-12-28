<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Origin extends DTO
{
    public string $name;

    public string $url;
}
