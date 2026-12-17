<?php

declare(strict_types=1);

namespace ContextDev\Web\WebScreenshotParams;

/**
 * View the page in light or dark mode.
 */
enum ColorScheme: string
{
    case LIGHT = 'light';

    case DARK = 'dark';
}
