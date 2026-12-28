<?php
declare(strict_types=1);

namespace RickAndMortySDK\Path\Location;

use \RickAndMortySDK\Collections\Integers;
use \SDKRuntime\Request\UriParams;

final class ByLocationId extends UriParams
{
    protected const array CSV = [
        'locationId',
    ];

    public Integers $locationId;
}
