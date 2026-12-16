<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Colors\Palette;

/**
 * Whether the color comes from the website or from a logo.
 */
enum Source: string
{
    case SITE = 'site';

    case LOGO = 'logo';
}
