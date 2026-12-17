<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Markdown;

/**
 * Where the Markdown came from: `markdown-direct` (published by the site) or `html-conversion` (converted from the page). Omitted for PDFs and other files.
 */
enum Source: string
{
    case MARKDOWN_DIRECT = 'markdown-direct';

    case HTML_CONVERSION = 'html-conversion';
}
