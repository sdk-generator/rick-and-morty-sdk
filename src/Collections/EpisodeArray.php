<?php

declare(strict_types=1);

namespace RickAndMortySDK\Collections;

/** @extends \TypedArray\TypedArray<\RickAndMortySDK\DTOs\Episode> */
final class EpisodeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \RickAndMortySDK\DTOs\Episode::class;
}
