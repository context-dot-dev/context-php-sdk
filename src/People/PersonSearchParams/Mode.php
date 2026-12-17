<?php

declare(strict_types=1);

namespace ContextDev\People\PersonSearchParams;

/**
 * `fast` (10 credits) matches role, location, and background. `ultra` (50 credits) checks every person against each part of your query and adds a `match` score. It can take up to 30 seconds, so set your client timeout to match.
 */
enum Mode: string
{
    case FAST = 'fast';

    case ULTRA = 'ultra';
}
