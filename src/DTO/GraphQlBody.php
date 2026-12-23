<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQlBody extends DTO
{
    #[Required]
    public string $query;

    public stdClass $variables;
}
