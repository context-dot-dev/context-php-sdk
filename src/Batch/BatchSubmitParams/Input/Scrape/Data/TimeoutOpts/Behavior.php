<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\TimeoutOpts;

/**
 * `fail` returns 408 at the deadline. `return-partial` returns whatever finished in time. `return-partial` requires at least 5000 ms. On `POST /web/scrape`, a single late output fails with `REQUEST_TIMEOUT` inside a 200 response either way.
 */
enum Behavior: string
{
    case FAIL = 'fail';

    case RETURN_PARTIAL = 'return-partial';
}
