<?php

declare(strict_types=1);

namespace ContextDev\News\NewsSearchResponse\Data\Match_;

/**
 * `primary` when the article is mainly about the company, `secondary` when it only mentions it.
 */
enum Level: string
{
    case PRIMARY = 'primary';

    case SECONDARY = 'secondary';
}
