<?php

declare(strict_types=1);

namespace ContextDev\Utility\UtilityPrefetchParams;

/**
 * What to prefetch. `brand` covers everything `POST /brand` returns; `styleguide` covers only the styleguide.
 */
enum Type: string
{
    case BRAND = 'brand';

    case STYLEGUIDE = 'styleguide';
}
