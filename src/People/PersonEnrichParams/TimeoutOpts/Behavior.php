<?php

declare(strict_types=1);

namespace ContextDev\People\PersonEnrichParams\TimeoutOpts;

/**
 * `fail` returns 408 at the deadline. `return-partial` returns whatever finished in time.
 */
enum Behavior: string
{
    case FAIL = 'fail';

    case RETURN_PARTIAL = 'return-partial';
}
