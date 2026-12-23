<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetASingleCharacterQuery extends QueryParams
{
    public int $page;
}
