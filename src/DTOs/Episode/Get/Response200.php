<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Episode\Get;

use \RickAndMortySDK\Collections\EpisodeArray;
use \RickAndMortySDK\DTOs\Info;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Info $info;

    public EpisodeArray $results;
}
