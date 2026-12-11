<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Network\Data;

/**
 * `utf8` for text, JSON, XML, and HTML bodies; `base64` for others.
 */
enum Encoding: string
{
    case UTF8 = 'utf8';

    case BASE64 = 'base64';
}
