<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\DTO\{GraphQlBody, GraphQlResponse200};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GraphqlApi extends RickAndMortySDK
{
    public static function post(
        GraphQlBody $body,
        ?Connector $connector = null,
        string|int|null $server = 'https://rickandmortyapi.com',
    ): GraphQlResponse200 {
        return self::call(
            method: Methods::POST,
            uri: '/graphql',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => GraphQlResponse200::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
