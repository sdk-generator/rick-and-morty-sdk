<?php
declare(strict_types=1);

namespace RickAndMortySDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Info extends DTO
{
    public int $count;

    public ?string $next;

    public int $pages;

    public ?string $prev;
}
