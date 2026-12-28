<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

use \RickAndMortySDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    public string $created;

    public string $dimension;

    public int $id;

    public string $name;

    public Strings $residents;

    public string $type;

    public string $url;
}
