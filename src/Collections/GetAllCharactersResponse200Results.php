<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTO\Character;
use \TypedArray\TypedCollection;

final class GetAllCharactersResponse200Results extends TypedCollection
{
    protected Character $type;
}
