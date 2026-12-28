<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \RickAndMortySDK\Api\CharacterApi;
use \RickAndMortySDK\Query\Character\Get as CharacterQuery;
use \SDKRuntime\Connector;

$connector = new Connector(CharacterApi::SERVERS[0]['url'], http_errors: true);

$query = new CharacterQuery(['name' => 'rick', 'status' => 'alive']);
$page = CharacterApi::get($query, connector: $connector);
foreach ($page->results as $character) {
    echo $character->name, ' (', $character->species, ")\n";
}
