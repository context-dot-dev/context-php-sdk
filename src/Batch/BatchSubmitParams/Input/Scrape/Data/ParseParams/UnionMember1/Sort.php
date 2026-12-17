<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ParseParams\UnionMember1;

/**
 * Order of reviews for `google-maps-reviews`: `newest` (default), `oldest`, `relevant`, `highest`, or `lowest`. Only this parser accepts it.
 */
enum Sort: string
{
    case NEWEST = 'newest';

    case OLDEST = 'oldest';

    case RELEVANT = 'relevant';

    case HIGHEST = 'highest';

    case LOWEST = 'lowest';
}
