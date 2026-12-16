<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Font;

enum UsedFor: string
{
    case H1 = 'h1';

    case H2 = 'h2';

    case H3 = 'h3';

    case H4 = 'h4';

    case P = 'p';

    case BUTTON = 'button';
}
