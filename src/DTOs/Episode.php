<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

use \RickAndMortySDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class Episode extends DTO
{
    public string $air_date;

    public Strings $characters;

    public string $created;

    public string $episode;

    public int $id;

    public string $name;

    public string $url;
}
