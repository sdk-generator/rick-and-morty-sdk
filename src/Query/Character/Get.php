<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query\Character;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $gender;

    public string $name;

    public int $page;

    public string $species;

    public string $status;

    public string $type;
}
