<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTO\Location;
use \TypedArray\TypedCollection;

final class GetAllLocationsResponse200Results extends TypedCollection
{
    protected Location $type;
}
