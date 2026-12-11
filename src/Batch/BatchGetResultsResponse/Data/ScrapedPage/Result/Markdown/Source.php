<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Markdown;

/**
 * Where the Markdown came from: `markdown-direct` when the site published it, `html-conversion` when we converted the page HTML. A page that switches source changes its Markdown without its content changing. Omitted when neither applies, such as for PDFs and other files.
 */
enum Source: string
{
    case MARKDOWN_DIRECT = 'markdown-direct';

    case HTML_CONVERSION = 'html-conversion';
}
