<?php

declare(strict_types=1);

namespace RickAndMortySDK\Params\Query\Character;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'gender' => 'gender',
            'name' => 'name',
            'page' => 'page',
            'species' => 'species',
            'status' => 'status',
            'type' => 'type',
        ],
    ];

    public ?string $gender;
    public ?string $name;
    public ?int $page;
    public ?string $species;
    public ?string $status;
    public ?string $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $gender = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $species = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($gender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->gender = $gender;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($species !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->species = $species;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
