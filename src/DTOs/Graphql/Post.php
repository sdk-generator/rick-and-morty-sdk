<?php

declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql;

final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'query',
    ];

    public string $query;
    public \RickAndMortySDK\DTOs\Graphql\Post\GraphqlVariablesDTO $variables;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'query' => is_string($value) ? $this->query = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
