<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data;

/**
 * `new` on your first scrape of this page with these content options, `changed` when it differs from your last scrape, `unchanged` otherwise.
 */
enum Status: string
{
    case NEW = 'new';

    case CHANGED = 'changed';

    case UNCHANGED = 'unchanged';
}
