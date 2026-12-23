<?php
declare(strict_types=1);

namespace RickAndMortySDK\Path;

use \RickAndMortySDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class EpisodeIdPath extends UriParams
{
    protected const array CSV = [
        'episodeId',
    ];

    #[Required]
    public Integers $episodeId;
}
