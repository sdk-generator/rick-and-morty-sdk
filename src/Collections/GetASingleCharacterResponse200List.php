<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTO\Character;
use \TypedArray\TypedCollection;

final class GetASingleCharacterResponse200List extends TypedCollection
{
    protected Character $type;
}
