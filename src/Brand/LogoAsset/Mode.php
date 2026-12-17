<?php

declare(strict_types=1);

namespace ContextDev\Brand\LogoAsset;

/**
 * Background the image suits. `has_opaque_background` works on both.
 */
enum Mode: string
{
    case LIGHT = 'light';

    case DARK = 'dark';

    case HAS_OPAQUE_BACKGROUND = 'has_opaque_background';
}
