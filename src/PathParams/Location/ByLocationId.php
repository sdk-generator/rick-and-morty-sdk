<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Location;

final class ByLocationId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'locationId',
    ];

    protected const array VALIDATION = [
        'locationId' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $locationId;

    /**
     * @param list<int> $locationId
     */
    public function __construct(array $locationId)
    {
        $this->locationId = $locationId;
        $this->validateLevel('request');
    }
}
