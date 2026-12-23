<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Episode\Get;

use \RickAndMortySDK\Collections\GetAllEpisodesResponse200Results;
use \RickAndMortySDK\DTOs\Info;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Info $info;

    public GetAllEpisodesResponse200Results $results;
}
