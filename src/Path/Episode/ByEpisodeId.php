<?php
declare(strict_types=1);

namespace RickAndMortySDK\Path\Episode;

use \RickAndMortySDK\Collections\Integers;
use \SDKRuntime\Request\UriParams;

final class ByEpisodeId extends UriParams
{
    protected const array CSV = [
        'episodeId',
    ];

    public Integers $episodeId;
}
