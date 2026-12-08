<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use RickAndMortySDK\Character;
use RickAndMortySDK\Configuration;
use RickAndMortySDK\Params\Query\Character\Get as CharacterFilter;
use RickAndMortySDK\PathParams\Character\ById;
use RickAndMortySDK\RickAndMortyAPISDK;

RickAndMortyAPISDK::configure(new Configuration());

$filter = new CharacterFilter(name: 'rick', status: 'alive');
$page = Character::get($filter);
echo $page->info->count, " living Ricks\n";
foreach ($page->results as $character) {
    echo '- ', $character->name, ' (', $character->species, ")\n";
}

$ids = new ById();
$ids->id = [1, 183];
echo json_encode(Character::getById($ids)), "\n";   // a character, or a list of them
