<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;

/**
 * `relevance` puts the closest matches first. `date_desc` puts the newest first and undated papers last. Both cover the top 250 matches.
 */
enum Sort: string
{
    case RELEVANCE = 'relevance';

    case DATE_DESC = 'date_desc';
}
