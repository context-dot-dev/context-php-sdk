<?php

declare(strict_types=1);

namespace ContextDev\News\NewsSearchResponse\Data;

/**
 * Type of coverage. `editorial` is independent reporting; `press_release`, `regulatory_filing`, and `advisory` are issued by companies.
 */
enum Type: string
{
    case EDITORIAL = 'editorial';

    case PRESS_RELEASE = 'press_release';

    case REGULATORY_FILING = 'regulatory_filing';

    case ADVISORY = 'advisory';
}
