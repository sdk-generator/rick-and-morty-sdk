<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetAllEpisodesQuery extends QueryParams
{
    public string $episode;

    public string $name;
}
