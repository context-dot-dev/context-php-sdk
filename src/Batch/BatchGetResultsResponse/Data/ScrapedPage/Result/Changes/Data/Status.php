<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data;

/**
 * `new` when you have not scraped this page with these content options before, `changed` when its content differs from your last scrape, `unchanged` when it is the same.
 */
enum Status: string
{
    case NEW = 'new';

    case CHANGED = 'changed';

    case UNCHANGED = 'unchanged';
}
