<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTO\GraphQlResponse200DataCharactersResultsItem;
use \TypedArray\TypedCollection;

final class GraphQlResponse200DataCharactersResults extends TypedCollection
{
    protected GraphQlResponse200DataCharactersResultsItem $type;
}
