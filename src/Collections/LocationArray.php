<?php

declare(strict_types=1);

namespace RickAndMortySDK\Collections;

/** @extends \TypedArray\TypedArray<\RickAndMortySDK\DTOs\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \RickAndMortySDK\DTOs\Location::class;
}
