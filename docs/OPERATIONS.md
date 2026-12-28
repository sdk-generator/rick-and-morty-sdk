# Rick and Morty SDK for PHP: operations

[All 8 operations](#operation-index) are available under `RickAndMortySDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/Graphql/Post.php) in this SDK.

```php
use \RickAndMortySDK\DTOs\Graphql\Post;
```

## Operation index

| Operation | HTTP | Path | Method under `RickAndMortySDK\Api` |
| --- | --- | --- | --- |
| Resources | GET | `/` | [`RootApi::get()`](../src/Api/RootApi.php#L14) |
| Get all characters | GET | `/character` | [`CharacterApi::get()`](../src/Api/CharacterApi.php#L19) |
| Get a single character | GET | `/character/{id}` | [`CharacterApi::getById()`](../src/Api/CharacterApi.php#L33) |
| Get all episodes | GET | `/episode` | [`EpisodeApi::get()`](../src/Api/EpisodeApi.php#L18) |
| Get a single episode | GET | `/episode/{episodeId}` | [`EpisodeApi::getByEpisodeId()`](../src/Api/EpisodeApi.php#L32) |
| GraphQL | POST | `/graphql` | [`GraphqlApi::post()`](../src/Api/GraphqlApi.php#L15) |
| Get all locations | GET | `/location` | [`LocationApi::get()`](../src/Api/LocationApi.php#L18) |
| Get single location | GET | `/location/{locationId}` | [`LocationApi::getByLocationId()`](../src/Api/LocationApi.php#L32) |
