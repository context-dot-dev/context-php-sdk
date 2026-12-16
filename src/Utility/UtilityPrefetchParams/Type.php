<?php

declare(strict_types=1);

namespace ContextDev\Utility\UtilityPrefetchParams;

/**
 * Data to prefetch. `brand` prepares everything `POST /brand` returns; `styleguide` prepares only the styleguide.
 */
enum Type: string
{
    case BRAND = 'brand';

    case STYLEGUIDE = 'styleguide';
}
