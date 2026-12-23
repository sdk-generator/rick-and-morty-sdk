<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters\Results\Item;
use \TypedArray\TypedCollection;

final class GraphQlResponse200DataCharactersResults extends TypedCollection
{
    protected Item $type;
}
