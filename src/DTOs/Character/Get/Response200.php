<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Character\Get;

use \RickAndMortySDK\Collections\GetAllCharactersResponse200Results;
use \RickAndMortySDK\DTOs\Info;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Info $info;

    public GetAllCharactersResponse200Results $results;
}
