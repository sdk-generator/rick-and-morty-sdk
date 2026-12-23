<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetAllLocationsQuery extends QueryParams
{
    public string $dimension;

    public string $name;

    public string $type;
}
