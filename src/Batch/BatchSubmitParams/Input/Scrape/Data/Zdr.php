<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data;

/**
 * Not available for batches, because batches store their results. `enabled` returns `ZDR_NOT_SUPPORTED`.
 */
enum Zdr: string
{
    case DISABLED = 'disabled';
}
