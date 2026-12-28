<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs\Graphql\Post;

use \RickAndMortySDK\DTOs\Graphql\Post\Response200\Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Data $data;
}
