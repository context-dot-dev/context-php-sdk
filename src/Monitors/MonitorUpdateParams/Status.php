<?php

declare(strict_types=1);

namespace ContextDev\Monitors\MonitorUpdateParams;

/**
 * `paused` stops scheduled runs. `active` resumes them and runs the monitor promptly.
 */
enum Status: string
{
    case ACTIVE = 'active';

    case PAUSED = 'paused';
}
