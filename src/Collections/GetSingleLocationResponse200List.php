<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Location;
use \TypedArray\TypedCollection;

final class GetSingleLocationResponse200List extends TypedCollection
{
    protected Location $type;
}
