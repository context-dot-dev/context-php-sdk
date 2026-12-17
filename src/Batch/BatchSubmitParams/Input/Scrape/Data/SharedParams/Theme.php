<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams;

/**
 * View the page in light or dark mode.
 */
enum Theme: string
{
    case LIGHT = 'light';

    case DARK = 'dark';
}
