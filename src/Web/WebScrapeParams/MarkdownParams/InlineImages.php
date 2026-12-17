<?php

declare(strict_types=1);

namespace ContextDev\Web\WebScrapeParams\MarkdownParams;

/**
 * How to write base64 images: `placeholder` shortens them, `preserve` keeps them in full. Needs `includeImages` (`html-conversion` only).
 */
enum InlineImages: string
{
    case PLACEHOLDER = 'placeholder';

    case PRESERVE = 'preserve';
}
