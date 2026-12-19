<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSetStorageParams;

/**
 * Destination service for batch result files.
 */
enum Type: string
{
    case S3 = 's3';
}
