<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query\Episode;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $episode;

    public string $name;
}
