<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Font;

/**
 * `google` for Google Fonts, `custom` for other font files. `null` when there is no file, such as for a system font.
 */
enum Source: string
{
    case GOOGLE = 'google';

    case CUSTOM = 'custom';
}
