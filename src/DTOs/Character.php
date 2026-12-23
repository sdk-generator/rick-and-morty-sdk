<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

use \RickAndMortySDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class Character extends DTO
{
    public string $created;

    public Strings $episode;

    public string $gender;

    public int $id;

    public string $image;

    public Origin $location;

    public string $name;

    public Origin $origin;

    public string $species;

    public string $status;

    public string $type;

    public string $url;
}
