<?php

declare(strict_types=1);

namespace RickAndMortySDK\Params\Query\Location;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $dimension;
    public ?string $name;
    public ?string $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $dimension = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($dimension !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dimension = $dimension;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
