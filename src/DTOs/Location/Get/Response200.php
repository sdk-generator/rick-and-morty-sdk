<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Location\Get;

use \RickAndMortySDK\Collections\GetAllLocationsResponse200Results;
use \RickAndMortySDK\DTOs\Info;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Info $info;

    public GetAllLocationsResponse200Results $results;
}
