<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;

/**
 * `fast` matches role, location, and background in seconds. `ultra` checks every person against each part of your query and adds a `match` score; it can take up to 30 seconds.
 */
enum Mode: string
{
    case FAST = 'fast';

    case ULTRA = 'ultra';
}
