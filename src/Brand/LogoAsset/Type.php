<?php

declare(strict_types=1);

namespace ContextDev\Brand\LogoAsset;

/**
 * `logo` is the wide version, `icon` the square one.
 */
enum Type: string
{
    case LOGO = 'logo';

    case ICON = 'icon';
}
