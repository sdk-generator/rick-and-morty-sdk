# Rick and Morty SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/rick-and-morty-sdk.svg)](https://packagist.org/packages/sdk-generator/rick-and-morty-sdk)

**Characters, locations and episodes of the Rick and Morty API as typed PHP, no API key.**

Every character, location and episode of the [Rick and Morty API](https://rickandmortyapi.com), one or several at a time, with its filters and pages. The API is free and needs no key.

> Unofficial. Not affiliated with, endorsed by or supported by the Rick and Morty API, its authors or the owners of Rick and Morty. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/rick-and-morty-sdk:^0.5.0"
```

## Quick start

Search for living characters called Rick. Each result exposes a name and species.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \RickAndMortySDK\Api\CharacterApi;
use \RickAndMortySDK\Query\Character\Get as CharacterQuery;
use \SDKRuntime\Connector;

$connector = new Connector(CharacterApi::SERVERS[0]['url'], http_errors: true);

$query = new CharacterQuery(['name' => 'rick', 'status' => 'alive']);
$page = CharacterApi::get($query, connector: $connector);
foreach ($page->results as $character) {
    echo $character->name, ' (', $character->species, ")\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 8 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/rick-and-morty-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `RickAndMortySDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\RickAndMortySDK\RickAndMortySDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

8 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `character` | 2 |
| `episode` | 2 |
| `location` | 2 |
| `/` | 1 |
| `graphql` | 1 |

## Good to know

- The API is free and rate limited: cache what you can.
- A Postman collection shows examples, not a contract: fields are typed from the saved answers, and none is required.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://rickandmortyapi.com/documentation)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
