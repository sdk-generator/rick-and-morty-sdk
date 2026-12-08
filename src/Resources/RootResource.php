<?php

declare(strict_types=1);

namespace RickAndMortySDK\Resources;

final class RootResource extends \RickAndMortySDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/',
        'responseType' => '\\RickAndMortySDK\\Responses\\Get',
    ];

    /**
     * Resources
     */
    public function get(): \RickAndMortySDK\Responses\Get
    {
        /** @var \RickAndMortySDK\Responses\Get $result */
        $result = $this->executeInputs(self::operation(self::GET));
        return $result;
    }
}
