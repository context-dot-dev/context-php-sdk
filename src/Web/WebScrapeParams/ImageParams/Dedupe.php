<?php

declare(strict_types=1);

namespace ContextDev\Web\WebScrapeParams\ImageParams;

/**
 * `visual` drops duplicate images and keeps the largest copy.
 */
enum Dedupe: string
{
    case NONE = 'none';

    case VISUAL = 'visual';
}
