<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \RickAndMortySDK\Collections\GetAllLocationsResponse200Results;
use \SDKRuntime\Models\DTO;

final class GetAllLocationsResponse200 extends DTO
{
    public Info $info;

    public GetAllLocationsResponse200Results $results;
}
