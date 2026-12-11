<?php

declare(strict_types=1);

namespace RickAndMortySDK\Responses\Character;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \RickAndMortySDK\DTOs\Info $info;
    public \RickAndMortySDK\Collections\CharacterArray $results;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'info' => $value instanceof \stdClass ? $this->info = new \RickAndMortySDK\DTOs\Info($value) : parent::assignMember($name, $value),
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \RickAndMortySDK\Collections\CharacterArray(\SDKGenerator\Runtime\Hydrator::models($value, \RickAndMortySDK\DTOs\Character::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
