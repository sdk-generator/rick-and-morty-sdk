<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Character;
use \TypedArray\TypedCollection;

final class CharacterArray extends TypedCollection
{
    protected Character $type;
}
