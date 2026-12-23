<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $query;

    public stdClass $variables;
}
