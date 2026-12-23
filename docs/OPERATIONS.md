# Rick and Morty SDK for PHP: operations

## DTO imports

In the Runtime 4 preview, named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Graphql/Post.php) in this SDK.

```php
use \RickAndMortySDK\DTOs\Graphql\Post;
```

## Runtime 3 operation index

8 operations. Each is a static method of a facade class (`RickAndMortySDK\...`); configure the SDK once with `RickAndMortyAPISDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| Resources | GET | `/` | `RootResource::get()` |
| Get all characters | GET | `/character` | `Character::get()` |
| Get a single character | GET | `/character/{id}` | `Character::getById()` |
| Get all episodes | GET | `/episode` | `Episode::get()` |
| Get a single episode | GET | `/episode/{episodeId}` | `Episode::getByEpisodeId()` |
| GraphQL | POST | `/graphql` | `Graphql::post()` |
| Get all locations | GET | `/location` | `Location::get()` |
| Get single location | GET | `/location/{locationId}` | `Location::getByLocationId()` |
