<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchListParams;

/**
 * How `q` matches. `prefix` (default) matches the start of a term, for search as you type. `exact` matches whole terms.
 */
enum SearchType: string
{
    case EXACT = 'exact';

    case PREFIX = 'prefix';
}
