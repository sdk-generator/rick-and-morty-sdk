<?php

declare(strict_types=1);

namespace RickAndMortySDK\Collections\Responses\Graphql\Post\Data\Characters;

/** @extends \TypedArray\TypedArray<\RickAndMortySDK\Responses\Graphql\Post\Data\Characters\CharactersResultsResponse> */
final class CharactersResultsResponseArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \RickAndMortySDK\Responses\Graphql\Post\Data\Characters\CharactersResultsResponse::class;
}
