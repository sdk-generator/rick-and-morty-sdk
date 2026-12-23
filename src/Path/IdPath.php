<?php
declare(strict_types=1);

namespace RickAndMortySDK\Path;

use \RickAndMortySDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdPath extends UriParams
{
    protected const array CSV = [
        'id',
    ];

    #[Required]
    public Integers $id;
}
