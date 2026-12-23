<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\DTOs\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RootApi extends RickAndMortySDK
{
    public static function get(
        ?Connector $connector = null,
    ): Response200 {
        return self::call(
            method: Methods::GET,
            uri: '/',
            auth: [],
            responses: [200 => Response200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
