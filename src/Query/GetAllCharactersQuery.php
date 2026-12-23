<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetAllCharactersQuery extends QueryParams
{
    public string $gender;

    public string $name;

    public int $page;

    public string $species;

    public string $status;

    public string $type;
}
