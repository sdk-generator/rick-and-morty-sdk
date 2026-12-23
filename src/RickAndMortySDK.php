<?php
declare(strict_types=1);

namespace RickAndMortySDK;

use \InvalidArgumentException;
use \LogicException;
use \SDKRuntime\{ApiClient, Connector};

abstract class RickAndMortySDK
{
    use ApiClient;

    public const array SERVERS = [
        [
            'url' => 'https://rickandmortyapi.com/api',
        ],
    ];

    final protected static function connection(?Connector $connector, string|int|null $server = null): Connector
    {
        $connector ??= static::$connector ?? throw new LogicException('Connect the SDK first.');
        if ($server !== null) {
            $connector = $connector->server($server);
        }
        if (!$connector->http_errors) {
            throw new InvalidArgumentException('Use http_errors: true to receive typed HTTP errors.');
        }
        return $connector;
    }
}
