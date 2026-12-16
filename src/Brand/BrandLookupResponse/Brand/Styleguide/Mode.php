<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide;

/**
 * Whether the website is mainly light or dark.
 */
enum Mode: string
{
    case LIGHT = 'light';

    case DARK = 'dark';
}
