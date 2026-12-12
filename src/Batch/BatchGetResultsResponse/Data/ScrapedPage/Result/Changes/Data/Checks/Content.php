<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks;

/**
 * Whether the page content changed since your last scrape. `null` when `status` is `new`.
 */
enum Content: string
{
    case CHANGED = 'changed';

    case UNCHANGED = 'unchanged';
}
