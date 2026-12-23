<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \RickAndMortySDK\Collections\GetAllCharactersResponse200Results;
use \SDKRuntime\Models\DTO;

final class GetAllCharactersResponse200 extends DTO
{
    public Info $info;

    public GetAllCharactersResponse200Results $results;
}
