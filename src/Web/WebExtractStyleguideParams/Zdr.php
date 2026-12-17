<?php

declare(strict_types=1);

namespace ContextDev\Web\WebExtractStyleguideParams;

/**
 * `enabled` keeps this request out of logs and traces, and its content out of usage logs. Brand data and hosted assets may still be stored. Needs ZDR on your organization, or returns 403 `ZDR_NOT_ENABLED`.
 */
enum Zdr: string
{
    case ENABLED = 'enabled';

    case DISABLED = 'disabled';
}
