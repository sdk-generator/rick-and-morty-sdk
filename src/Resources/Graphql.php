<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class Graphql extends \RickAndMortySDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/graphql',
        'responseType' => '\\RickAndMortySDK\\Responses\\Graphql\\Post',
        'serverUrl' => 'https://rickandmortyapi.com',
        'requestBody' => [
            'type' => '\\RickAndMortySDK\\DTOs\\Graphql\\Post',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * GraphQL
     */
    public function post(\RickAndMortySDK\DTOs\Graphql\Post $body): \RickAndMortySDK\Responses\Graphql\Post
    {
        /** @var \RickAndMortySDK\Responses\Graphql\Post $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
