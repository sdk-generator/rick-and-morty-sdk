<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \RickAndMortySDK\Collections\GetAllEpisodesResponse200Results;
use \SDKRuntime\Models\DTO;

final class GetAllEpisodesResponse200 extends DTO
{
    public Info $info;

    public GetAllEpisodesResponse200Results $results;
}
