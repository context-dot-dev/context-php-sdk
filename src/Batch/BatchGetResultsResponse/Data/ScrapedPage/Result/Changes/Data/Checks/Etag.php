<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks;

/**
 * Whether the page's `ETag` header changed since your last scrape. `null` when this scrape or the last one had no `ETag`.
 */
enum Etag: string
{
    case CHANGED = 'changed';

    case UNCHANGED = 'unchanged';
}
