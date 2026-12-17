<?php

declare(strict_types=1);

namespace ContextDev\Web\WebAnswersParams;

/**
 * `fast` (10 credits) answers quickly, in up to 30 seconds. `ultra` (100 credits, the default) reads more sources for deeper research, in up to 50 seconds.
 */
enum Mode: string
{
    case FAST = 'fast';

    case ULTRA = 'ultra';
}
