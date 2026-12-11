<?php

declare(strict_types=1);

namespace RickAndMortySDK\Collections;

/** @extends \TypedArray\TypedArray<\RickAndMortySDK\DTOs\Character> */
final class CharacterArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \RickAndMortySDK\DTOs\Character::class;
}
