<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;

/**
 * `fast` returns in about 2 seconds. `ultra` checks every company against each part of your query; it can take up to 20 seconds.
 */
enum Mode: string
{
    case FAST = 'fast';

    case ULTRA = 'ultra';
}
