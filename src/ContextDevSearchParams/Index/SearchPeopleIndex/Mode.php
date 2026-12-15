<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;

/**
 * `fast` matches on role, location, and background in seconds, with queries up to 500 characters. `ultra` checks every person against each part of your query, adds a `match` score, and takes queries up to 5000 characters; it can take up to 30 seconds.
 */
enum Mode: string
{
    case FAST = 'fast';

    case ULTRA = 'ultra';
}
