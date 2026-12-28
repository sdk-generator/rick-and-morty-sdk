<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections\Graphql\Post\Response200\Data\Characters;

use \RickAndMortySDK\DTOs\Graphql\Post\Response200\Data\Characters\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
