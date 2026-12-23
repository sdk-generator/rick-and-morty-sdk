<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Character;
use \TypedArray\TypedCollection;

final class GetASingleCharacterResponse200List extends TypedCollection
{
    protected Character $type;
}
