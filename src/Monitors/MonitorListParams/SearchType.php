<?php

declare(strict_types=1);

namespace ContextDev\Monitors\MonitorListParams;

/**
 * How `q` matches. `prefix` (default) matches the start of words and allows one typo. `exact` matches whole words.
 */
enum SearchType: string
{
    case EXACT = 'exact';

    case PREFIX = 'prefix';
}
