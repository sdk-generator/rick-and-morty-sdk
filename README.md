# Rick and Morty SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/rick-and-morty-sdk.svg)](https://packagist.org/packages/sdk-generator/rick-and-morty-sdk)

**Characters, locations and episodes of the Rick and Morty API as typed PHP, no API key.**

Every character, location and episode of the [Rick and Morty API](https://rickandmortyapi.com), one or several at a time, with its filters and pages. The API is free and needs no key.

> Unofficial. Not affiliated with, endorsed by or supported by the Rick and Morty API, its authors or the owners of Rick and Morty. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`Post`](docs/OPERATIONS.md#dto-imports) from `RickAndMortySDK\DTOs\Graphql`. The following sections describe the published Runtime 3 package.

## Why this SDK

- **Generated from a Postman collection.** The API publishes no OpenAPI document; the generator reads the community Postman collection and infers the models from its saved answers.
- Free API without a key: install and call.
- **Checked against the live service.** The SDK called the real API for every request of the collection; the one answer that did not fit (the last page, whose `next` is `null`) led to a fix in the generator, and this version reads it.
- **One or several.** `/character/2` answers a character and `/character/1,183` a list; the SDK types the identifier as a list and the answer as either.
- **Generated from a public Postman collection, never edited by hand.** `src/` is produced by [sdk-generator](https://github.com/sdk-generator/sdk-generator) from the Postman collection described in [contract/SOURCE.md](contract/SOURCE.md), on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the source changes you regenerate, you do not patch.
- **Typed end to end.** 8 operations with typed inputs and responses. A request is a model whose fields are checked where you assign them (PHP 8.4 property hooks); an answer is a model; a list is a typed collection. PHPStan at the maximum level reports no error on the whole SDK.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or later. The package uses sdk-runtime 3.x.

```bash
composer require sdk-generator/rick-and-morty-sdk
```

## Quick start

```php
<?php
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

$ids = new ById(id: [1, 183]);
echo json_encode(Character::getById($ids)), "\n";   // a character, or a list of them
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## What it covers

8 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `character` | 2 |
| `episode` | 2 |
| `location` | 2 |
| `/` | 1 |
| `graphql` | 1 |

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- The API is free and rate limited: cache what you can.
- A Postman collection shows examples, not a contract: fields are typed from the saved answers, and none is required.
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://rickandmortyapi.com/documentation)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
