<?php

declare(strict_types=1);

namespace ContextDev\Monitors\MonitorRotateWebhookSecretResponse;

/**
 * `active` runs on schedule. `failed` keeps running and returns to `active` on the next success. `paused` waits until you set it to `active`; repeated failures or low credits also pause a monitor.
 */
enum Status: string
{
    case ACTIVE = 'active';

    case PAUSED = 'paused';

    case FAILED = 'failed';
}
