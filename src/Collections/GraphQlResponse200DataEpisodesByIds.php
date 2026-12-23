<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Location2;
use \TypedArray\TypedCollection;

final class GraphQlResponse200DataEpisodesByIds extends TypedCollection
{
    protected Location2 $type;
}
