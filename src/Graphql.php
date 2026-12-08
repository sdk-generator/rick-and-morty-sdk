<?php

declare(strict_types=1);

namespace RickAndMortySDK;

final class Graphql extends \RickAndMortySDK\RickAndMortyAPISDK
{
    /** POST /graphql [operationId: graphQl] */
    /**
     * GraphQL
     */
    public static function post(\RickAndMortySDK\DTOs\Graphql\Post $body): \RickAndMortySDK\Responses\Graphql\Post
    {
        return self::client()->resource(\RickAndMortySDK\Resources\Graphql::class)->post($body);
    }
}
