<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \SDKRuntime\Models\DTO;

final class GraphQlResponse200 extends DTO
{
    public GraphQlResponse200Data $data;
}
