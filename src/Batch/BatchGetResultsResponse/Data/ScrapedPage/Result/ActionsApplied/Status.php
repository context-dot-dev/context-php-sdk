<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\ActionsApplied;

/**
 * `applied` when the result was confirmed on the page, `failed` when it wasn't, and `skipped` when the action never ran.
 */
enum Status: string
{
    case APPLIED = 'applied';

    case FAILED = 'failed';

    case SKIPPED = 'skipped';
}
