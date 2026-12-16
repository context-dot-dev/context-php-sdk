<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Font;

/**
 * `google` for Google Fonts, `custom` for any other font file. `null` when the font has no file, such as a system font.
 */
enum Source: string
{
    case GOOGLE = 'google';

    case CUSTOM = 'custom';
}
