<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data;

/**
 * `new` when you have not scraped this page with these content options before, `changed` when any check in `changesParams.compareBy` changed since your last scrape, `unchanged` otherwise.
 */
enum Status: string
{
    case NEW = 'new';

    case CHANGED = 'changed';

    case UNCHANGED = 'unchanged';
}
