<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ChangesParams;

enum CompareBy: string
{
    case CONTENT = 'content';

    case ETAG = 'etag';
}
