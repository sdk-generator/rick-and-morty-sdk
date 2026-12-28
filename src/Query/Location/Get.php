<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query\Location;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $dimension;

    public string $name;

    public string $type;
}
