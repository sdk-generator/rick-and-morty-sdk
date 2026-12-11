<?php

declare(strict_types=1);

namespace RickAndMortySDK\PathParams\Character;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    protected const array VALIDATION = [
        'id' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<int> */
    public array $id;

    /**
     * @param list<int> $id
     */
    public function __construct(array $id)
    {
        $this->id = $id;
        $this->validateLevel('request');
    }
}
