<?php

declare(strict_types=1);

namespace ContextDev\Monitors\MonitorListAccountRunsResponse\Data;

/**
 * `baseline` runs record a fresh starting point. `scheduled` runs, including on-demand ones, check for changes.
 */
enum RunType: string
{
    case BASELINE = 'baseline';

    case SCHEDULED = 'scheduled';
}
