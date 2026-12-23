<?php
declare(strict_types=1);

namespace RickAndMortySDK\Collections;

use \RickAndMortySDK\DTOs\Episode;
use \TypedArray\TypedCollection;

final class GetAllEpisodesResponse200Results extends TypedCollection
{
    protected Episode $type;
}
