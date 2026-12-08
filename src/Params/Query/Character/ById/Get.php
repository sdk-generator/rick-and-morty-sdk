<?php

declare(strict_types=1);

namespace RickAndMortySDK\Params\Query\Character\ById;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page' => 'page',
        ],
    ];

    public ?int $page;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->validateLevel('request');
    }
}
