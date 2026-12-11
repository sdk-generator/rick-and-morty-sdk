<?php

declare(strict_types=1);

namespace RickAndMortySDK\Params\Query\Episode;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $episode;
    public ?string $name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $episode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($episode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->episode = $episode;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        $this->validateLevel('request');
    }
}
