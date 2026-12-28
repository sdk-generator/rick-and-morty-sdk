<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\DTOs\Graphql\Post;
use \RickAndMortySDK\DTOs\Graphql\Post\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GraphqlApi extends RickAndMortySDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
        string|int|null $server = 'https://rickandmortyapi.com',
    ): Response200 {
        return self::call(
            method: Methods::POST,
            uri: '/graphql',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
