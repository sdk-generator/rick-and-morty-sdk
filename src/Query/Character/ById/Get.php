<?php
declare(strict_types=1);

namespace RickAndMortySDK\Query\Character\ById;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $page;
}
