<?php

declare(strict_types=1);

namespace ContextDev\Web\WebScrapeParams\ChangesParams;

enum CompareBy: string
{
    case CONTENT = 'content';

    case ETAG = 'etag';
}
