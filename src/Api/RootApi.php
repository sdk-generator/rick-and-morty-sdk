<?php
declare(strict_types=1);

namespace RickAndMortySDK\Api;

use \UnexpectedValueException;
use \RickAndMortySDK\RickAndMortySDK;
use \RickAndMortySDK\DTO\ResourcesResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RootApi extends RickAndMortySDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResourcesResponse200 {
        return self::call(
            method: Methods::GET,
            uri: '/',
            auth: [],
            responses: [200 => ResourcesResponse200::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
