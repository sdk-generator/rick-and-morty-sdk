<?php
declare(strict_types=1);

namespace RickAndMortySDK\Path\Character;

use \RickAndMortySDK\Collections\Integers;
use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    protected const array CSV = [
        'id',
    ];

    public Integers $id;
}
